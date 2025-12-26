@extends('frontend.layout')

@section('content')

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="row">
    <div class="col-md-5">
        <img src="{{ asset('storage/'.$product->image) }}"
             class="img-fluid rounded shadow">
    </div>

    <div class="col-md-7">
        <h3>{{ $product->name }}</h3>
                <h4>{{ $product->description }}</h4>

        <h4 class="text-success">{{ $product->price }} EGP</h4>

        <p class="mt-3">
            Available Quantity: {{ $product->stock }}
        </p>

        
        <form method="POST" action="{{ route('cart.add',$product->id) }}">
       @csrf
    <button class="btn btn-primary">
        Add to Cart
    </button>

    <a href="{{ route('shop') }}" class="btn btn-secondary">
                Back
            </a>
</form>
    </div>
</div>

@endsection
