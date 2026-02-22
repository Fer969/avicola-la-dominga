@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-slate-800">Dashboard</h1>
    <p class="text-slate-600">Resumen del sistema</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    <div class="bg-white rounded-lg shadow p-4">
        <p class="text-sm text-slate-500">Productos activos</p>
        <p class="text-2xl font-bold text-slate-800">{{ $stats['products_active'] }}</p>
    </div>
    <div class="bg-white rounded-lg shadow p-4">
        <p class="text-sm text-slate-500">Solicitudes pendientes</p>
        <p class="text-2xl font-bold text-amber-600">{{ $stats['inquiries_pending'] }}</p>
    </div>
    <div class="bg-white rounded-lg shadow p-4">
        <p class="text-sm text-slate-500">Pedidos este mes</p>
        <p class="text-2xl font-bold text-slate-800">{{ $stats['orders_this_month'] }}</p>
    </div>
    <div class="bg-white rounded-lg shadow p-4">
        <p class="text-sm text-slate-500">Usuarios</p>
        <p class="text-2xl font-bold text-slate-800">{{ $stats['users_count'] }}</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="px-4 py-3 border-b bg-slate-50 font-semibold">Últimas solicitudes</div>
        <ul class="divide-y">
            @forelse($recentInquiries as $inquiry)
                <li class="px-4 py-3 flex justify-between items-center">
                    <div>
                        <a href="{{ route('admin.inquiries.show', $inquiry) }}" class="text-slate-800 hover:underline">{{ Str::limit($inquiry->subject, 40) }}</a>
                        <span class="text-xs text-slate-500 block">{{ $inquiry->created_at->diffForHumans() }}</span>
                    </div>
                    <span class="text-xs px-2 py-1 rounded {{ $inquiry->status === 'pending' ? 'bg-amber-100 text-amber-800' : 'bg-slate-100 text-slate-600' }}">{{ $inquiry->status }}</span>
                </li>
            @empty
                <li class="px-4 py-6 text-slate-500">No hay solicitudes recientes.</li>
            @endforelse
        </ul>
        <div class="px-4 py-2 bg-slate-50 text-right">
            <a href="{{ route('admin.inquiries.index') }}" class="text-sm text-amber-600 hover:underline">Ver todas</a>
        </div>
    </div>
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="px-4 py-3 border-b bg-slate-50 font-semibold">Últimos pedidos</div>
        <ul class="divide-y">
            @forelse($recentOrders as $order)
                <li class="px-4 py-3 flex justify-between items-center">
                    <div>
                        <a href="{{ route('admin.orders.show', $order) }}" class="text-slate-800 hover:underline">#{{ $order->id }} — {{ $order->customer_name }}</a>
                        <span class="text-xs text-slate-500 block">{{ $order->created_at->diffForHumans() }}</span>
                    </div>
                    <span class="text-sm font-medium">${{ number_format($order->total_amount, 0, ',', '.') }}</span>
                </li>
            @empty
                <li class="px-4 py-6 text-slate-500">No hay pedidos recientes.</li>
            @endforelse
        </ul>
        <div class="px-4 py-2 bg-slate-50 text-right">
            <a href="{{ route('admin.orders.index') }}" class="text-sm text-amber-600 hover:underline">Ver todos</a>
        </div>
    </div>
</div>
@endsection
