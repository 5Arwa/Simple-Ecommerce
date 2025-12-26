@extends('admin.layout')

@section('title', 'Create Category')
@section('header', 'Add Category')

@section('content')

<form method="POST" action="{{ route('categories.store') }}">
    @csrf

    <div class="mb-4">
        <label class="block mb-1 font-medium">Category Name</label>
        <input type="text" name="name"
               class="w-full border border-gray-300 rounded-lg p-2
                      focus:outline-none focus:ring-2 focus:ring-blue-500">
    </div>

    <button class="btn btn-success px-4">
    Save
</button>
<a href="{{ route('categories.index') }}" class="btn btn-secondary">
    Cancel
</a>

</form>

@endsection
