<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        // Eager-loads category and variants (sizes, prices, stock) in 2 queries
        $products = Product::with(['category', 'variants'])
            ->where('status', 'AVAILABLE')
            ->get();

        return view('shop.index', compact('products'));
    }
}