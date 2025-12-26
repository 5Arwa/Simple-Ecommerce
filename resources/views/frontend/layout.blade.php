<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>UrbanFit</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        body {
            background: #f8f9fa;
        }

        .product-card img {
            height: 200px;
            object-fit: cover;
        }

        /* Cart Button */
        .cart-btn {
            position: relative;
            background: #fd7e14;
            color: #fff;
            padding: 6px 14px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 500;
        }

        .cart-btn:hover {
            background: #e8590c;
            color: #fff;
        }

        .cart-count {
            position: absolute;
            top: -6px;
            right: -6px;
            background: #dc3545;
            color: #fff;
            font-size: 12px;
            padding: 2px 6px;
            border-radius: 50%;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('shop') }}">
         UrbanFit
        </a>

        <div class="d-flex align-items-center gap-3">

            <!-- Cart -->
            <a href="{{ route('cart.index') }}" class="cart-btn">
                <i class="fa-solid fa-cart-shopping"></i>
                <span class="cart-count">
                    {{ auth()->user()?->cart?->items()->count() ?? 0 }}

                </span>
            </a>

            @auth
                <span class="text-white">
                    Hi {{ auth()->user()->name }}
                </span>

                <form method="POST" action="{{ route('logout') }}" class="d-inline">
                    @csrf
                    <button class="btn btn-sm btn-outline-light">
                        Logout
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-sm btn-outline-light">
                    Login
                </a>
                <a href="{{ route('register') }}" class="btn btn-sm btn-warning text-dark">
                    Register
                </a>
            @endauth
        </div>
    </div>
</nav>

<div class="container my-4">
    @yield('content')
</div>

</body>
</html>
