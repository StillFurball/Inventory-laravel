<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;    
use App\Models\Category;

class DashboardController extends Controller
{
    public function index()
    {
        $productCount = Product::count();
        $categoryCount = Category::count();
        $lowStockProducts = Product::where('stock','<',4)->get();

        return view('dashboard', compact('productCount','categoryCount','lowStockProducts'));
    }
}
