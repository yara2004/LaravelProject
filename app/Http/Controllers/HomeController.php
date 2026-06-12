<?php

namespace App\Http\Controllers;

use App\Models\Occasion;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        $occasions = Occasion::all();
        $featured = Product::with('occasion')->latest()->take(6)->get();
        return view('home', compact('occasions', 'featured'));
    }
}
