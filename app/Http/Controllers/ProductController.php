<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function products() {
        return view ('Hospital.Product.products');
    }

    public function product_create() {
        return view('Hospital.Product.product_create');
    }
}
