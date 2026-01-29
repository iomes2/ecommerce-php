<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class OrderController extends Controller
{
    /**
     * Get all orders for the authenticated user
     */
    public function index()
    {
        $userId = auth('api')->id();
        
        $orders = Order::where('user_id', $userId)
            ->with('orderItems.product')
            ->orderBy('created_at', 'desc')
            ->get();
        
        return response()->json([
            'success' => true,
            'data' => $orders
        ]);
    }

    /**
     * Create a new order from cart items
     */
    public function store(Request $request)
    {
        // Use json()->all() para requests com Content-Type: application/json
        $data = $request->json()->all() ?: $request->all();
        
        $validator = Validator::make($data, [
            'address_id' => 'nullable|exists:addresses,id',
            'shipping_address' => 'required_without:address_id|array',
            'shipping_address.street' => 'required_with:shipping_address|string',
            'shipping_address.number' => 'required_with:shipping_address|string',
            'shipping_address.complement' => 'nullable|string',
            'shipping_address.neighborhood' => 'required_with:shipping_address|string',
            'shipping_address.city' => 'required_with:shipping_address|string',
            'shipping_address.state' => 'required_with:shipping_address|string',
            'shipping_address.zip_code' => 'required_with:shipping_address|string',
            'shipping_address.label' => 'nullable|string',
            'save_address' => 'boolean',
            'billing_address' => 'nullable|array',
            'payment_method' => 'required|string|in:credit_card,debit_card,pix,boleto',
            'notes' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 400);
        }

        $userId = auth('api')->id();
        
        // Get cart items
        $cartItems = CartItem::where('user_id', $userId)
            ->with('product')
            ->get();

        if ($cartItems->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Cart is empty'
            ], 400);
        }

        // Calculate total
        $total = 0;
        foreach ($cartItems as $item) {
            // Check stock availability
            if ($item->product->stock_quantity < $item->quantity) {
                return response()->json([
                    'success' => false,
                    'message' => "Insufficient stock for product: {$item->product->name}"
                ], 400);
            }
            $total += $item->product->price * $item->quantity;
        }

        DB::beginTransaction();

        try {
            $addressId = null;
            $shippingAddressData = null;

            // Se um address_id foi fornecido, buscar o endereço
            if (isset($data['address_id'])) {
                $address = \App\Models\Address::where('id', $data['address_id'])
                    ->where('user_id', $userId)
                    ->first();

                if (!$address) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Address not found'
                    ], 404);
                }

                $addressId = $address->id;
                $shippingAddressData = [
                    'street' => $address->street,
                    'number' => $address->number,
                    'complement' => $address->complement,
                    'neighborhood' => $address->neighborhood,
                    'city' => $address->city,
                    'state' => $address->state,
                    'zip_code' => $address->zip_code,
                ];
            } else {
                // Usar o endereço fornecido
                $shippingAddressData = $data['shipping_address'];

                \Log::info('📮 Verificando save_address', [
                    'save_address_isset' => isset($data['save_address']),
                    'save_address_value' => $data['save_address'] ?? 'não definido',
                    'shipping_address' => $data['shipping_address'] ?? 'não definido'
                ]);

                // Se save_address for true, salvar o endereço
                if (isset($data['save_address']) && $data['save_address']) {
                    \Log::info('💾 Salvando novo endereço...');
                    
                    $newAddress = \App\Models\Address::create([
                        'user_id' => $userId,
                        'label' => $data['shipping_address']['label'] ?? null,
                        'street' => $data['shipping_address']['street'],
                        'number' => $data['shipping_address']['number'],
                        'complement' => $data['shipping_address']['complement'] ?? null,
                        'neighborhood' => $data['shipping_address']['neighborhood'],
                        'city' => $data['shipping_address']['city'],
                        'state' => strtoupper($data['shipping_address']['state']),
                        'zip_code' => $data['shipping_address']['zip_code'],
                        'is_default' => false
                    ]);
                    $addressId = $newAddress->id;
                    
                    \Log::info('✅ Endereço salvo com sucesso', ['address_id' => $addressId]);
                } else {
                    \Log::info('⏭️ Endereço não será salvo (save_address = false ou não definido)');
                }
            }

            // Generate unique order number
            $orderNumber = 'ORD-' . strtoupper(uniqid());
            
            // Use shipping address as billing if not provided
            $billingAddress = $data['billing_address'] ?? $shippingAddressData;
            
            \Log::info('Criando pedido', [
                'user_id' => $userId,
                'total' => $total,
                'cart_items_count' => $cartItems->count()
            ]);
            
            // Create order (Laravel converte automaticamente para JSON por causa do cast)
            $order = Order::create([
                'user_id' => $userId,
                'address_id' => $addressId,
                'order_number' => $orderNumber,
                'total_amount' => $total,
                'shipping_amount' => 0,
                'tax_amount' => 0,
                'status' => 'pending',
                'shipping_address' => $shippingAddressData,
                'billing_address' => $billingAddress,
                'payment_method' => $data['payment_method'],
                'payment_status' => 'pending',
                'notes' => $data['notes'] ?? null
            ]);
            
            \Log::info('Pedido criado com sucesso', ['order_id' => $order->id]);

            // Create order items and update product stock
            foreach ($cartItems as $cartItem) {
                $itemTotal = $cartItem->product->price * $cartItem->quantity;
                
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $cartItem->product_id,
                    'product_name' => $cartItem->product->name,
                    'product_sku' => $cartItem->product->sku ?? null,
                    'quantity' => $cartItem->quantity,
                    'price' => $cartItem->product->price,
                    'total' => $itemTotal
                ]);

                // Update product stock
                $product = Product::find($cartItem->product_id);
                $product->stock_quantity -= $cartItem->quantity;
                $product->save();
            }

            // Clear cart
            CartItem::where('user_id', $userId)->delete();

            DB::commit();

            // Load relationships
            $order->load('orderItems.product');

            return response()->json([
                'success' => true,
                'message' => 'Order created successfully',
                'data' => $order
            ], 201);

        } catch (\Exception $e) {
            DB::rollback();
            
            \Log::error('Erro ao criar pedido:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'user_id' => $userId,
                'request_data' => $request->all()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to create order',
                'error' => $e->getMessage(),
                'debug' => config('app.debug') ? [
                    'file' => $e->getFile(),
                    'line' => $e->getLine(),
                    'trace' => $e->getTraceAsString()
                ] : null
            ], 500);
        }
    }

    /**
     * Get a specific order
     */
    public function show($id)
    {
        $userId = auth('api')->id();
        
        $order = Order::where('id', $id)
            ->where('user_id', $userId)
            ->with('orderItems.product')
            ->first();

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Order not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $order
        ]);
    }

    /**
     * Get all orders (Admin only)
     */
    public function adminIndex()
    {
        $orders = Order::with(['user', 'orderItems.product'])
            ->orderBy('created_at', 'desc')
            ->get();
        
        return response()->json([
            'success' => true,
            'data' => $orders
        ]);
    }

    /**
     * Update order status (Admin only)
     */
    public function updateStatus(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'status' => 'required|string|in:pending,processing,shipped,delivered,cancelled'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 400);
        }

        $order = Order::find($id);

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Order not found'
            ], 404);
        }

        $order->status = $request->status;
        
        // Update payment status if order is delivered
        if ($request->status === 'delivered') {
            $order->payment_status = 'paid';
        }
        
        $order->save();

        return response()->json([
            'success' => true,
            'message' => 'Order status updated',
            'data' => $order
        ]);
    }
}
