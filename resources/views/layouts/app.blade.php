<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Kasir POS')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #fefce8; color: #1e293b; }
        .navbar-pos { background: linear-gradient(90deg, #facc15 0%, #eab308 100%); box-shadow: 0 2px 10px rgba(202, 138, 4, 0.18); }
        .navbar-pos .navbar-brand, .navbar-pos .nav-link { color: #1e293b !important; font-weight: 600; }
        .navbar-pos .nav-link.active, .navbar-pos .nav-link:hover { background-color: rgba(255, 255, 255, 0.45); border-radius: 8px; }
        .card { border: 1px solid #fde047; border-radius: 12px; box-shadow: 0 4px 14px rgba(234, 179, 8, 0.08); }
        .btn-primary { background-color: #eab308; border-color: #eab308; color: #1e293b; font-weight: 600; }
        .btn-primary:hover { background-color: #ca8a04; border-color: #ca8a04; color: #fff; }
        .table thead th { background-color: #fef08a; color: #1e293b; border-bottom-color: #facc15; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-pos mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold px-2" href="{{ route('orders.index') }}">Kasir POS</a>
        <div class="navbar-nav gap-1">
            <a class="nav-link px-3 {{ request()->routeIs('orders.*') ? 'active' : '' }}" href="{{ route('orders.index') }}">Transaksi</a>
            <a class="nav-link px-3 {{ request()->routeIs('products.*') ? 'active' : '' }}" href="{{ route('products.index') }}">Produk</a>
            <a class="nav-link px-3 {{ request()->routeIs('categories.*') ? 'active' : '' }}" href="{{ route('categories.index') }}">Kategori</a>
            <a class="nav-link px-3 {{ request()->routeIs('customers.*') ? 'active' : '' }}" href="{{ route('customers.index') }}">Pelanggan</a>
        </div>
    </div>
</nav>
<div class="container pb-5">
    @if (session('success'))
        <div class="alert alert-success border-0 shadow-sm">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger border-0 shadow-sm">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    @yield('content')
</div>
</body>
</html>