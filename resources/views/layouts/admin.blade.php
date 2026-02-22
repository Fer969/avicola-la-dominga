<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Panel Admin') — La Dominga</title>
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    @stack('styles')
</head>
<body class="bg-gray-100 min-h-screen">
    <div class="flex">
        <aside class="w-64 min-h-screen bg-slate-800 text-white shadow-lg flex flex-col">
            <div class="p-4 border-b border-slate-700">
                <a href="{{ route('admin.dashboard') }}" class="text-lg font-semibold">La Dominga Admin</a>
            </div>
            <nav class="p-2 flex-1">
                <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded {{ request()->routeIs('admin.dashboard') ? 'bg-amber-600' : 'hover:bg-slate-700' }}">Dashboard</a>
                <a href="{{ route('admin.categories.index') }}" class="block px-3 py-2 rounded {{ request()->routeIs('admin.categories.*') ? 'bg-amber-600' : 'hover:bg-slate-700' }}">Categorías</a>
                <a href="{{ route('admin.products.index') }}" class="block px-3 py-2 rounded {{ request()->routeIs('admin.products.*') ? 'bg-amber-600' : 'hover:bg-slate-700' }}">Productos</a>
                <a href="{{ route('admin.orders.index') }}" class="block px-3 py-2 rounded {{ request()->routeIs('admin.orders.*') ? 'bg-amber-600' : 'hover:bg-slate-700' }}">Pedidos</a>
                <a href="{{ route('admin.inquiries.index') }}" class="block px-3 py-2 rounded {{ request()->routeIs('admin.inquiries.*') ? 'bg-amber-600' : 'hover:bg-slate-700' }}">Solicitudes</a>
                <a href="{{ route('admin.recipes.index') }}" class="block px-3 py-2 rounded {{ request()->routeIs('admin.recipes.*') ? 'bg-amber-600' : 'hover:bg-slate-700' }}">Recetas</a>
            </nav>
            <div class="p-4 border-t border-slate-700">
                <a href="{{ route('home') }}" class="text-sm text-slate-400 hover:text-white block">Ver sitio público</a>
                <form method="POST" action="{{ route('logout') }}" class="mt-2">
                    @csrf
                    <button type="submit" class="text-sm text-slate-400 hover:text-white">Cerrar sesión</button>
                </form>
            </div>
        </aside>
        <main class="flex-1 p-6">
            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-800 rounded" role="alert">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-800 rounded" role="alert">
                    {{ session('error') }}
                </div>
            @endif
            @yield('content')
        </main>
    </div>
    @stack('scripts')
</body>
</html>
