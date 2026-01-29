<?php

namespace App\Http\Controllers;

use App\Models\Address;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AddressController extends Controller
{

    public function index()
    {
        $userId = auth('api')->id();
        
        $addresses = Address::where('user_id', $userId)
            ->orderBy('is_default', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();
        
        return response()->json([
            'success' => true,
            'data' => $addresses
        ]);
    }


    public function store(Request $request)
    {
        $data = $request->json()->all();
        
        \Log::info('📥 Dados recebidos no controller:', [
            'data' => $data
        ]);

        $validator = Validator::make($data, [
            'label' => 'nullable|string|max:255',
            'street' => 'required|string|max:255',
            'number' => 'required|string|max:20',
            'complement' => 'nullable|string|max:255',
            'neighborhood' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'state' => 'required|string|size:2',
            'zip_code' => 'required|string|max:9',
            'is_default' => 'boolean'
        ]);

        if ($validator->fails()) {
            \Log::error('❌ Validação falhou:', [
                'errors' => $validator->errors()->toArray()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 400);
        }

        $userId = auth('api')->id();

        if ($request->json('is_default')) {
            Address::where('user_id', $userId)
                ->update(['is_default' => false]);
        }

        $address = Address::create([
            'user_id' => $userId,
            'label' => $data['label'] ?? null,
            'street' => $data['street'],
            'number' => $data['number'],
            'complement' => $data['complement'] ?? null,
            'neighborhood' => $data['neighborhood'],
            'city' => $data['city'],
            'state' => strtoupper($data['state']),
            'zip_code' => $data['zip_code'],
            'is_default' => $data['is_default'] ?? false
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Address created successfully',
            'data' => $address
        ], 201);
    }


    public function update(Request $request, $id)
    {
        $userId = auth('api')->id();
        
        $address = Address::where('user_id', $userId)
            ->where('id', $id)
            ->first();

        if (!$address) {
            return response()->json([
                'success' => false,
                'message' => 'Address not found'
            ], 404);
        }

        $data = $request->json()->all();

        $validator = Validator::make($data, [
            'label' => 'nullable|string|max:255',
            'street' => 'string|max:255',
            'number' => 'string|max:20',
            'complement' => 'nullable|string|max:255',
            'neighborhood' => 'string|max:255',
            'city' => 'string|max:255',
            'state' => 'string|size:2',
            'zip_code' => 'string|max:9',
            'is_default' => 'boolean'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 400);
        }

        if (isset($data['is_default']) && $data['is_default']) {
            Address::where('user_id', $userId)
                ->where('id', '!=', $id)
                ->update(['is_default' => false]);
        }

        $address->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Address updated successfully',
            'data' => $address
        ]);
    }


    public function destroy($id)
    {
        $userId = auth('api')->id();
        
        $address = Address::where('user_id', $userId)
            ->where('id', $id)
            ->first();

        if (!$address) {
            return response()->json([
                'success' => false,
                'message' => 'Address not found'
            ], 404);
        }

        $address->delete();

        return response()->json([
            'success' => true,
            'message' => 'Address deleted successfully'
        ]);
    }


    public function setDefault($id)
    {
        $userId = auth('api')->id();
        
        $address = Address::where('user_id', $userId)
            ->where('id', $id)
            ->first();

        if (!$address) {
            return response()->json([
                'success' => false,
                'message' => 'Address not found'
            ], 404);
        }

        Address::where('user_id', $userId)
            ->where('id', '!=', $id)
            ->update(['is_default' => false]);

        $address->update(['is_default' => true]);

        return response()->json([
            'success' => true,
            'message' => 'Default address updated successfully',
            'data' => $address
        ]);
    }
}
