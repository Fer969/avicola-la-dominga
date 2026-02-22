@extends('layouts.admin')

@section('title', 'Pedidos')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-slate-800">Pedidos</h1>
    <a href="{{ route('admin.orders.create') }}" class="px-4 py-2 bg-amber-600 text-white rounded hover:bg-amber-700">Nuevo pedido</a>
</div>

@if(request('status'))
    <p class="mb-4 text-slate-600">Filtro: estado <strong>{{ request('status') }}</strong>. <a href="{{ route('admin.orders.index') }}" class="text-amber-600 hover:underline">Quitar</a></p>
@endif

<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="min-w-full divide-y divide-slate-200">
        <thead class="bg-slate-50">
            <tr>
                <th class="px-4 py-3 text-left text-xs font-medium text-slate-600 uppercase">#</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-slate-600 uppercase">Cliente</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-slate-600 uppercase">Total</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-slate-600 uppercase">Estado</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-slate-600 uppercase">Fecha</th>
                <th class="px-4 py-3 text-right text-xs font-medium text-slate-600 uppercase">Acciones</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200">
            @forelse($orders as $order)
                <tr>
                    <td class="px-4 py-3 font-mono">{{ $order->id }}</td>
                    <td class="px-4 py-3">{{ $order->customer_name }} <span class="text-slate-500 text-sm block">{{ $order->customer_email }}</span></td>
                    <td class="px-4 py-3">${{ number_format($order->total_amount, 0, ',', '.') }}</td>
                    <td class="px-4 py-3">
                        <span class="px-2 py-1 text-xs rounded
                            @if($order->status === 'pending') bg-amber-100 text-amber-800
                            @elseif($order->status === 'processing') bg-blue-100 text-blue-800
                            @elseif($order->status === 'completed') bg-green-100 text-green-800
                            @elseif($order->status === 'cancelled') bg-red-100 text-red-800
                            @else bg-slate-100 text-slate-600 @endif">{{ $order->status }}</span>
                    </td>
                    <td class="px-4 py-3 text-slate-600">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                    <td class="px-4 py-3 text-right">
                        <a href="{{ route('admin.orders.show', $order) }}" class="text-amber-600 hover:underline mr-2">Ver</a>
                        <a href="{{ route('admin.orders.edit', $order) }}" class="text-amber-600 hover:underline">Editar</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-4 py-8 text-center text-slate-500">No hay pedidos.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-4 py-3 border-t flex justify-between items-center">
        <div>
            <a href="{{ route('admin.orders.index') }}" class="text-sm mr-2 {{ !request('status') ? 'font-semibold' : '' }}">Todos</a>
            @foreach(['pending','processing','completed','cancelled'] as $s)
                <a href="{{ route('admin.orders.index', ['status' => $s]) }}" class="text-sm mr-2 {{ request('status') === $s ? 'font-semibold' : '' }}">{{ $s }}</a>
            @endforeach
        </div>
        {{ $orders->links() }}
    </div>
</div>
@endsection
