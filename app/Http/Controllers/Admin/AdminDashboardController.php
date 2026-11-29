<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Review;
use App\Models\Order;

class AdminDashboardController extends Controller
{
    public function index()
    {
        return view('admin.index', [
            'productsCount' => Product::count(),
            'categoriesCount' => Category::count(),
            'pendingReviews' => Review::where('moderation_status', 'pending')->count(),
            'ordersCount' => Order::count(),
        ]);
    }
}
