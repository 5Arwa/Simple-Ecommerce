<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;


class OrderController extends Controller
{
    //

     public function store()
    {
        $cart = auth()->user()->cart;

        if (!$cart || $cart->items->count()==0) {
            return back();
        }

        $total = 0;
        foreach ($cart->items as $item) {
            $total += $item->product->price * $item->quantity;
        }

        $order = Order::create([
            'user_id'=>auth()->id(),
            'total_price'=>$total
        ]);

        foreach ($cart->items as $item) {
            OrderItem::create([
                'order_id'=>$order->id,
                'product_id'=>$item->product_id,
                'quantity'=>$item->quantity,
                'price' => $item->product->price
            ]);
        }

        // clear cart
        $cart->items()->delete();

        return redirect()->route('orders.index')
            ->with('success','Order placed successfully');
    }

     public function index()
    {
        $orders = auth()->user()->orders()->latest()->get();
        return view('frontend.orders.index', compact('orders'));
    }

}
