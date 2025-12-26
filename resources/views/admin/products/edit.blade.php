@extends('admin.layout')

@section('content')

<div class="card shadow-sm">
    <div class="card-header bg-warning text-dark">
        <h5 class="mb-0">Edit Product</h5>
    </div>

    <div class="card-body">

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('products.update',$product->id) }}"
              method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Category</label>
                <select name="category_id" class="form-select">
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}"
                            @selected($category->id == $product->category_id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Product Name</label>
                <input type="text" name="name"
                       value="{{ old('name',$product->name) }}"
                       class="form-control">
            </div>
            <div class="mb-3">
                <label class="form-label">Description</label>
                <input type="text" name="description"
                       value="{{ old('description',$product->description) }}"
                       class="form-control">
            </div>

            <div class="mb-3">
                <label class="form-label">Price</label>
                <input type="number" name="price"
                       value="{{ old('price',$product->price) }}"
                       class="form-control">
            </div>

            <div class="mb-3">
                <label class="form-label">Stock</label>
                <input type="number" name="stock"
                       value="{{ old('stock',$product->stock) }}"
                       class="form-control">
            </div>

            <div class="mb-3">
                <label class="form-label">Image</label>
                <input type="file" name="image" class="form-control">

                @if($product->image)
                    <img src="{{ asset('storage/'.$product->image) }}"
                         class="mt-2 rounded"
                         width="80">
                @endif
            </div>

            <div class="mb-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="1" @selected($product->status==1)>Active</option>
                    <option value="0" @selected($product->status==0)>Inactive</option>
                </select>
            </div>

            <button class="btn btn-success">Update</button>
            <a href="{{ route('products.index') }}" class="btn btn-secondary">
                Back
            </a>

        </form>
    </div>
</div>

@endsection
