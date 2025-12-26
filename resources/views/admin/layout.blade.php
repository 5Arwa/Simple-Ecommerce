<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Font --}}
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Cairo', sans-serif;
            background: #f4f6f9;
        }
        .sidebar {
            background: #1e293b;
            min-height: 100vh;
        }
        .sidebar a {
            color: #fff;
            display: block;
            padding: 12px;
            text-decoration: none;
        }
        .sidebar a:hover {
            background: #2563eb;
        }
        .content {
            padding: 20px;
        }
    </style>
</head>
<body>

<div class="d-flex">
    <div class="sidebar p-3">
        <h5 class="text-white mb-4">Admin</h5>
        <a href="{{ route('categories.index') }}">Categories</a>
        <a href="{{ route('products.index') }}">Products</a>
        <a href="{{ route('shop') }}">Shop</a>
        <form method="POST" action="{{ route('logout') }}" class="mt-4">
    @csrf
    <button type="submit"
        class="btn btn-danger w-100">
        Logout
    </button>
</form>
    </div>

    <div class="flex-grow-1 content">
        @yield('content')
    </div>
</div>

</body>
</html>
