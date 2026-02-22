@extends('layouts.admin')

@section('title', 'Editar pedido #' . $order->id)

@section('content')
<div class="mb-6">
    <a href="{{ route('admin.orders.show', $order) }}" class="text-amber-600 hover:underline">← Pedido #{{ $order->id }}</a>
    <h1 class="text-2xl font-bold text-slate-800 mt-2">Editar pedido</h1>
</div>

<form action="{{ route('admin.orders.update', $order) }}" method="POST" class="bg-white rounded-lg shadow p-6 max-w-2xl">
    @csrf
    @method('PUT')
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label for="customer_name" class="block text-sm font-medium text-slate-700 mb-1">Nombre cliente *</label>
            <input type="text" name="customer_name" id="customer_name" value="{{ old('customer_name', $order->customer_name) }}" required class="w-full rounded border-slate-300">
            @error('customer_name')<p class="text-red-600 text-sm">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="customer_email" class="block text-sm font-medium text-slate-700 mb-1">Email *</label>
            <input type="email" name="customer_email" id="customer_email" value="{{ old('customer_email', $order->customer_email) }}" required class="w-full rounded border-slate-300">
            @error('customer_email')<p class="text-red-600 text-sm">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="customer_phone" class="block text-sm font-medium text-slate-700 mb-1">Teléfono</label>
            <input type="text" name="customer_phone" id="customer_phone" value="{{ old('customer_phone', $order->customer_phone) }}" class="w-full rounded border-slate-300">
        </div>
        <div>
            <label for="user_id" class="block text-sm font-medium text-slate-700 mb-1">Usuario</label>
            <select name="user_id" id="user_id" class="w-full rounded border-slate-300">
                <option value="">—</option>
                @foreach($users as $u)
                    <option value="{{ $u->id }}" {{ old('user_id', $order->user_id) == $u->id ? 'selected' : '' }}>{{ $u->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="status" class="block text-sm font-medium text-slate-700 mb-1">Estado *</label>
            <select name="status" id="status" class="w-full rounded border-slate-300">
                @foreach(['draft','pending','processing','completed','cancelled'] as $s)
                    <option value="{{ $s }}" {{ old('status', $order->status) == $s ? 'selected' : '' }}>{{ $s }}</option>
                @endforeach
            </select>
        </div>
        <div class="md:col-span-2">
            <label for="notes" class="block text-sm font-medium text-slate-700 mb-1">Notas</label>
            <textarea name="notes" id="notes" rows="2" class="w-full rounded border-slate-300">{{ old('notes', $order->notes) }}</textarea>
        </div>
    </div>
    <p class="text-sm text-slate-500 mt-2">Para cambiar items del pedido, elimina y crea uno nuevo o edita en base de datos.</p>
    <div class="mt-4">
        <button type="submit" class="px-4 py-2 bg-amber-600 text-white rounded hover:bg-amber-700">Guardar</button>
    </div>
</form>
@endsection
