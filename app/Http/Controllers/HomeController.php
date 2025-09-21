<?php

namespace App\Http\Controllers;

use App\models\Product;

class HomeController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->limit(4)->orderBy('created_at', 'asc')->get();
        return view('pages.home', compact('products'));
    }
}
