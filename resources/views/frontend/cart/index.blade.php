@extends('frontend.layout')

@section('content')

<h4>Your Cart</h4>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if(!$cart || $cart->items->count()==0)
    <p>Your cart is empty</p>
@else
<table class="table">
    <tr>
        <th>Product</th>
        <th>Qty</th>
        <th>Price</th>
        <th></th>
    </tr>

    @foreach($cart->items as $item)
    <tr>
        <td>{{ $item->product->name }}</td>
        <td>{{ $item->quantity }}</td>
        <td>{{ $item->product->price * $item->quantity }} EGP</td>
        <td>
            <form method="POST" action="{{ route('cart.remove',$item->id) }}">
                @csrf
                @method('DELETE')
                <button class="btn btn-sm btn-danger">X</button>
            </form>
        </td>

        
    </tr>

    @endforeach
</table>
<form method="POST" action="{{ route('checkout') }}">
    @csrf
    <button class="btn btn-success">
        Checkout
    </button>
</form>
<a href="{{ route('shop') }}" class="btn btn-secondary">
                Back
            </a>
@endif

@endsection
