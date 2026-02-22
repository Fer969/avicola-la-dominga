@extends('layouts.admin')

@section('title', 'Nuevo pedido')

@section('content')
<div class="mb-6">
    <a href="{{ route('admin.orders.index') }}" class="text-amber-600 hover:underline">← Pedidos</a>
    <h1 class="text-2xl font-bold text-slate-800 mt-2">Nuevo pedido</h1>
</div>

<form action="{{ route('admin.orders.store') }}" method="POST" class="bg-white rounded-lg shadow p-6 max-w-3xl">
    @csrf
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
        <div>
            <label for="customer_name" class="block text-sm font-medium text-slate-700 mb-1">Nombre cliente *</label>
            <input type="text" name="customer_name" id="customer_name" value="{{ old('customer_name') }}" required class="w-full rounded border-slate-300">
            @error('customer_name')<p class="text-red-600 text-sm">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="customer_email" class="block text-sm font-medium text-slate-700 mb-1">Email *</label>
            <input type="email" name="customer_email" id="customer_email" value="{{ old('customer_email') }}" required class="w-full rounded border-slate-300">
            @error('customer_email')<p class="text-red-600 text-sm">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="customer_phone" class="block text-sm font-medium text-slate-700 mb-1">Teléfono</label>
            <input type="text" name="customer_phone" id="customer_phone" value="{{ old('customer_phone') }}" class="w-full rounded border-slate-300">
        </div>
        <div>
            <label for="user_id" class="block text-sm font-medium text-slate-700 mb-1">Usuario (opcional)</label>
            <select name="user_id" id="user_id" class="w-full rounded border-slate-300">
                <option value="">—</option>
                @foreach($users as $u)
                    <option value="{{ $u->id }}" {{ old('user_id') == $u->id ? 'selected' : '' }}>{{ $u->name }} ({{ $u->email }})</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="status" class="block text-sm font-medium text-slate-700 mb-1">Estado *</label>
            <select name="status" id="status" class="w-full rounded border-slate-300">
                @foreach(['draft','pending','processing','completed','cancelled'] as $s)
                    <option value="{{ $s }}" {{ old('status', 'pending') == $s ? 'selected' : '' }}>{{ $s }}</option>
                @endforeach
            </select>
        </div>
        <div class="md:col-span-2">
            <label for="notes" class="block text-sm font-medium text-slate-700 mb-1">Notas</label>
            <textarea name="notes" id="notes" rows="2" class="w-full rounded border-slate-300">{{ old('notes') }}</textarea>
        </div>
    </div>

    <div class="border-t pt-6">
        <h3 class="font-semibold text-slate-800 mb-3">Items del pedido</h3>
        <div id="order-items">
            @for($i = 0; $i < 5; $i++)
                <div class="flex gap-2 items-center mb-2">
                    <select name="items[{{ $i }}][product_id]" class="flex-1 rounded border-slate-300">
                        <option value="">— Producto (opcional) —</option>
                        @foreach($products as $p)
                            <option value="{{ $p->id }}" {{ old('items.'.$i.'.product_id') == $p->id ? 'selected' : '' }}>{{ $p->name }} — ${{ number_format($p->price, 0, ',', '.') }}</option>
                        @endforeach
                    </select>
                    <input type="number" name="items[{{ $i }}][quantity]" value="{{ old('items.'.$i.'.quantity', 0) }}" min="0" placeholder="Cant." class="w-24 rounded border-slate-300">
                </div>
            @endfor
        </div>
        <p class="text-sm text-slate-500 mt-2">Al menos una fila debe tener producto y cantidad mayor a 0.</p>
    </div>

    <div class="mt-6">
        <button type="submit" class="px-4 py-2 bg-amber-600 text-white rounded hover:bg-amber-700">Crear pedido</button>
    </div>
</form>
@endsection
