<?php

namespace App\Http\Controllers;

use Illuminate\Routing\Controller;
use App\Models\Category;
use App\Models\Parfum;

class CategoryController extends Controller
{
    public function show($id)
    {
        $parfums = Parfum::where('category_id', $id)->get();

        return view('kategori', compact('parfums'));
    }
}

