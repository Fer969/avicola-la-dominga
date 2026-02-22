@extends('layouts.admin')

@section('title', 'Pedido #' . $order->id)

@section('content')
<div class="mb-6">
    <a href="{{ route('admin.orders.index') }}" class="text-amber-600 hover:underline">← Pedidos</a>
    <h1 class="text-2xl font-bold text-slate-800 mt-2">Pedido #{{ $order->id }}</h1>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="font-semibold text-slate-800 mb-3">Cliente</h2>
        <p><strong>{{ $order->customer_name }}</strong></p>
        <p class="text-slate-600">{{ $order->customer_email }}</p>
        <p class="text-slate-600">{{ $order->customer_phone ?? '—' }}</p>
        @if($order->user)
            <p class="text-sm text-slate-500 mt-2">Usuario registrado: {{ $order->user->name }}</p>
        @endif
    </div>
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="font-semibold text-slate-800 mb-3">Estado</h2>
        <span class="px-3 py-1 rounded
            @if($order->status === 'pending') bg-amber-100 text-amber-800
            @elseif($order->status === 'processing') bg-blue-100 text-blue-800
            @elseif($order->status === 'completed') bg-green-100 text-green-800
            @elseif($order->status === 'cancelled') bg-red-100 text-red-800
            @else bg-slate-100 text-slate-600 @endif">{{ $order->status }}</span>
        <p class="text-slate-500 text-sm mt-2">Fecha: {{ $order->created_at->format('d/m/Y H:i') }}</p>
        @if($order->notes)
            <p class="mt-2 text-slate-700"><strong>Notas:</strong> {{ $order->notes }}</p>
        @endif
    </div>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden mt-6">
    <div class="px-4 py-3 border-b font-semibold">Detalle del pedido</div>
    <table class="min-w-full divide-y divide-slate-200">
        <thead class="bg-slate-50">
            <tr>
                <th class="px-4 py-2 text-left text-xs font-medium text-slate-600">Producto</th>
                <th class="px-4 py-2 text-right text-xs font-medium text-slate-600">Cantidad</th>
                <th class="px-4 py-2 text-right text-xs font-medium text-slate-600">P. unit.</th>
                <th class="px-4 py-2 text-right text-xs font-medium text-slate-600">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $item)
                <tr>
                    <td class="px-4 py-2">{{ $item->product->name ?? '—' }}</td>
                    <td class="px-4 py-2 text-right">{{ $item->quantity }}</td>
                    <td class="px-4 py-2 text-right">${{ number_format($item->unit_price, 0, ',', '.') }}</td>
                    <td class="px-4 py-2 text-right">${{ number_format($item->subtotal, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot class="bg-slate-50 font-semibold">
            <tr>
                <td colspan="3" class="px-4 py-3 text-right">Total</td>
                <td class="px-4 py-3 text-right">${{ number_format($order->total_amount, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>
</div>

<div class="mt-4">
    <a href="{{ route('admin.orders.edit', $order) }}" class="px-4 py-2 bg-amber-600 text-white rounded hover:bg-amber-700">Editar pedido</a>
</div>
@endsection
