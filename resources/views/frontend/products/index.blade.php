@extends('frontend.layout')

@section('content')
<div class="mb-4">
    <a href="{{ route('shop') }}"
       class="btn btn-outline-dark me-2 {{ request('category') ? '' : 'active' }}">
        All
    </a>

    @foreach($categories as $category)
        <a href="{{ route('shop', ['category' => $category->id]) }}"
           class="btn btn-outline-primary me-2
           {{ request('category') == $category->id ? 'active' : '' }}">
            {{ $category->name }}
        </a>
    @endforeach
</div>




<div class="row">
@foreach($products as $product)
    <div class="col-md-3 mb-4">
        <div class="card product-card shadow-sm">
            <img src="{{ asset('storage/'.$product->image) }}" class="card-img-top">

            <div class="card-body">
                <h6>{{ $product->name }}</h6>

                <p class="fw-bold text-primary">{{ $product->price }} EGP</p>

                <a href="{{ route('shop.show',$product->slug) }}"
                   class="btn btn-sm btn-dark w-100">
                    View
                </a>
            </div>
        </div>
    </div>
@endforeach
</div>

@endsection
