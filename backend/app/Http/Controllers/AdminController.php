<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{

    public function dashboard()
    {
        try {
            $stats = [
                'total_products' => Product::count(),
                'active_products' => Product::where('is_active', true)->count(),
                'total_categories' => Category::count(),
                'total_orders' => Order::count(),
                'total_users' => User::where('is_admin', false)->count(),
                'low_stock_products' => Product::where('stock_quantity', '<=', 10)->count(),
                'recent_orders' => Order::with('user')->latest()->take(5)->get(),
                'top_products' => Product::with('category')
                    ->orderBy('stock_quantity', 'desc')
                    ->take(5)
                    ->get()
            ];

            return response()->json([
                'success' => true,
                'data' => $stats
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching dashboard data',
                'error' => $e->getMessage()
            ], 500);
        }
    }


    public function users()
    {
        try {
            $users = User::orderBy('created_at', 'desc')->get();
            
            return response()->json([
                'success' => true,
                'data' => $users
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching users',
                'error' => $e->getMessage()
            ], 500);
        }
    }


    public function toggleUserAdmin(Request $request, $userId)
    {
        try {
            $user = User::findOrFail($userId);
            $user->is_admin = !$user->is_admin;
            $user->save();

            return response()->json([
                'success' => true,
                'message' => 'User admin status updated successfully',
                'data' => $user
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating user status',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}