<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    //

    public function index(Request $request)
    {


        $categories = Category::all();

       if ($request->category) {
        $products = Product::where('status', 1)
            ->where('category_id', $request->category)
            ->get();
    } else {
        $products = Product::where('status', 1)->get();
    }


        return view('frontend.products.index', compact('products', 'categories'));
        // $products = Product::where('status',1)->latest()->get();
        // return view('frontend.products.index', compact('products'));
    }

    public function show($slug)
    {
        $product = Product::where('slug', $slug)->firstOrFail();
        return view('frontend.products.show', compact('product'));
    }
}
