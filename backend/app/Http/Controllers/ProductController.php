<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Product::with('category')->active();

        // Search functionality
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('description', 'LIKE', "%{$search}%")
                  ->orWhere('sku', 'LIKE', "%{$search}%");
            });
        }

        // Filter by category
        if ($request->has('category_id') && $request->category_id) {
            $query->where('category_id', $request->category_id);
        }

        // Filter by price range
        if ($request->has('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }
        
        if ($request->has('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        // Sort
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $products = $query->get();
        
        return response()->json([
            'success' => true,
            'data' => $products
        ]);
    }

    /**
     * Display all products for admin (including inactive).
     */
    public function adminIndex()
    {
        $products = Product::with('category')->get();
        
        return response()->json([
            'success' => true,
            'data' => $products
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'stock_quantity' => 'required|integer|min:0',
            'sku' => 'required|string|unique:products,sku',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'image_urls' => 'nullable|string',
            'is_active' => 'boolean'
        ]);

        $productData = $request->all();
        $productData['is_active'] = $request->get('is_active', true);

        // Handle multiple images upload
        $images = [];
        
        // Process uploaded files
        if ($request->hasFile('images')) {
            $uploadedFiles = $request->file('images');
            
            // Ensure it's an array
            if (!is_array($uploadedFiles)) {
                $uploadedFiles = [$uploadedFiles];
            }
            
            foreach ($uploadedFiles as $image) {
                $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                
                // Save directly to public/storage/products
                $destinationPath = public_path('storage/products');
                if (!file_exists($destinationPath)) {
                    mkdir($destinationPath, 0755, true);
                }
                $image->move($destinationPath, $imageName);
                
                $images[] = '/storage/products/' . $imageName;
            }
        }
        
        // Process image URLs
        if ($request->filled('image_urls')) {
            $imageUrls = $request->input('image_urls');
            
            // Split URLs by comma or newline
            $urlArray = preg_split('/[\r\n,]+/', $imageUrls, -1, PREG_SPLIT_NO_EMPTY);
            
            foreach ($urlArray as $url) {
                $url = trim($url);
                if (filter_var($url, FILTER_VALIDATE_URL)) {
                    $images[] = $url;
                }
            }
        }
        
        $productData['images'] = $images;
        
        // Remove temporary fields
        unset($productData['image_urls']);

        $product = Product::create($productData);

        return response()->json([
            'success' => true,
            'message' => 'Product created successfully',
            'data' => $product->load('category')
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $product = Product::with('category')->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $product
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $product = Product::findOrFail($id);
        
        $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|required|string',
            'price' => 'sometimes|required|numeric|min:0',
            'category_id' => 'sometimes|required|exists:categories,id',
            'stock_quantity' => 'sometimes|required|integer|min:0',
            'sku' => 'sometimes|required|string|unique:products,sku,' . $id,
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'image_urls' => 'nullable|string',
            'is_active' => 'boolean',
            'keep_existing_images' => 'boolean'
        ]);

        $productData = $request->all();
        $images = [];
        
        // Keep existing images if requested
        if ($request->get('keep_existing_images', false)) {
            $images = $product->images ?? [];
        } else {
            // Delete old images if not keeping them
            if ($product->images && is_array($product->images)) {
                foreach ($product->images as $imageUrl) {
                    if (strpos($imageUrl, '/storage/products/') === 0) {
                        $oldImagePath = public_path(str_replace('/storage/', 'storage/', $imageUrl));
                        if (file_exists($oldImagePath)) {
                            unlink($oldImagePath);
                        }
                    }
                }
            }
        }

        // Process uploaded files
        if ($request->hasFile('images')) {
            $uploadedFiles = $request->file('images');
            
            // Ensure it's an array
            if (!is_array($uploadedFiles)) {
                $uploadedFiles = [$uploadedFiles];
            }
            
            foreach ($uploadedFiles as $image) {
                $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                
                // Save directly to public/storage/products
                $destinationPath = public_path('storage/products');
                if (!file_exists($destinationPath)) {
                    mkdir($destinationPath, 0755, true);
                }
                $image->move($destinationPath, $imageName);
                
                $images[] = '/storage/products/' . $imageName;
            }
        }
        
        // Process image URLs
        if ($request->filled('image_urls')) {
            $imageUrls = $request->input('image_urls');
            
            // Split URLs by comma or newline
            $urlArray = preg_split('/[\r\n,]+/', $imageUrls, -1, PREG_SPLIT_NO_EMPTY);
            
            foreach ($urlArray as $url) {
                $url = trim($url);
                if (filter_var($url, FILTER_VALIDATE_URL)) {
                    $images[] = $url;
                }
            }
        }
        
        $productData['images'] = $images;
        
        // Remove temporary fields
        unset($productData['image_urls']);
        unset($productData['keep_existing_images']);

        $product->update($productData);

        return response()->json([
            'success' => true,
            'message' => 'Product updated successfully',
            'data' => $product->load('category')
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $product = Product::find($id);
        
        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Produto não encontrado'
            ], 404);
        }
        
        // Delete images if exists
        if ($product->images && is_array($product->images)) {
            foreach ($product->images as $imageUrl) {
                if (strpos($imageUrl, '/storage/products/') !== false) {
                    $imagePath = str_replace('/storage/', '', $imageUrl);
                    if (\Storage::disk('public')->exists($imagePath)) {
                        \Storage::disk('public')->delete($imagePath);
                    }
                }
            }
        }
        
        $product->delete();

        return response()->json([
            'success' => true,
            'message' => 'Produto excluído com sucesso'
        ]);
    }
}
