<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CategoriesController extends Controller
{
    public function categories() {
        return view('Hospital.Categories.categories');
    }

    public function create() {
        return view('Hospital.Categories.categories_create');
    }
    
    public function edit() {
        return view('Hospital.Categories.categories_edit');
    }
}
