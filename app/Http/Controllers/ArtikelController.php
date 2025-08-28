<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\Artikel;
use App\Models\Category;

class ArtikelController extends Controller
{
  public function show($slug)
    { 
        $categories = Category::all();
        $artikel = Artikel::where('slug', $slug)->firstOrFail();
        return view('artikel', compact('artikel','categories'));
    }
}