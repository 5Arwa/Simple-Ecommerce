<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Cart;
use App\Models\CartItem;



class CartController extends Controller
{
    //
    public function index()
    {
        $cart = auth()->user()->cart;
        // dd($cart);
        return view('frontend.cart.index', compact('cart'));
    }

   public function add(Product $product)
    {
        $cart = auth()->user()->cart ?? 
                Cart::create(['user_id'=>auth()->id()]);

        $item = $cart->items()->where('product_id',$product->id)->first();

        if ($item) {
            $item->increment('quantity');
        } else {
            $cart->items()->create([
                'product_id'=>$product->id,
                'price' => $product->price,
                'quantity'=>1
            ]);
        }
     return back()->with('success','Added to cart');
    }


    public function remove($id)
    {
        CartItem::findOrFail($id)->delete();
        return back()->with('success','Item removed');
    }
}
