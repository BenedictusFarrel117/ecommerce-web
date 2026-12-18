<?php

namespace App\Http\Controllers;

use App\Models\Product;

class KatalogController extends Controller
{
    public function index()
    {
        $products = Product::all();
        return view('katalog', compact('products'));
    }

    public function payment(Product $product)
    {
        return view('payment', compact('product'));
    }
}