<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Artikel;

class CategoryController extends Controller
{

    public function index()
    {
        $categories = Category::all();
        $artikel = Artikel::latest()->first();
        $artikels = Artikel::latest()->skip(1)->take(4)->get();
        return view('home', compact('categories', 'artikel', 'artikels'));
    }
    public function show($slug)
    {  
        $categories = Category::all();
        $category = Category::where('slug', $slug)->firstOrFail();
        $artikels = $category->artikels()->latest()->get();
        return view('category', compact('category', 'artikels','categories'));
    }

}