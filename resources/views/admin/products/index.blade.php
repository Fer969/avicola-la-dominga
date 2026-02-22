@extends('layouts.admin')

@section('title', 'Productos')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-slate-800">Productos</h1>
    <a href="{{ route('admin.products.create') }}" class="px-4 py-2 bg-amber-600 text-white rounded hover:bg-amber-700">Nuevo producto</a>
</div>

<form method="GET" class="mb-4 flex flex-wrap gap-2 items-center">
    <input type="text" name="q" value="{{ request('q') }}" placeholder="Buscar..." class="rounded border-slate-300">
    <select name="category_id" class="rounded border-slate-300">
        <option value="">Todas las categorías</option>
        @foreach($categories as $c)
            <option value="{{ $c->id }}" {{ request('category_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
        @endforeach
    </select>
    <select name="active" class="rounded border-slate-300">
        <option value="">Todos</option>
        <option value="1" {{ request('active') === '1' ? 'selected' : '' }}>Activos</option>
        <option value="0" {{ request('active') === '0' ? 'selected' : '' }}>Inactivos</option>
    </select>
    <button type="submit" class="px-3 py-1 bg-slate-200 rounded">Filtrar</button>
</form>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="min-w-full divide-y divide-slate-200">
        <thead class="bg-slate-50">
            <tr>
                <th class="px-4 py-3 text-left text-xs font-medium text-slate-600 uppercase">Imagen</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-slate-600 uppercase">Nombre</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-slate-600 uppercase">Categoría</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-slate-600 uppercase">Precio</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-slate-600 uppercase">Estado</th>
                <th class="px-4 py-3 text-right text-xs font-medium text-slate-600 uppercase">Acciones</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200">
            @forelse($products as $product)
                <tr>
                    <td class="px-4 py-3">
                        @if($product->image_url_display)
                            <img src="{{ $product->image_url_display }}" alt="" class="w-12 h-12 object-cover rounded">
                        @else
                            <span class="text-slate-400">—</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 font-medium">{{ $product->name }}</td>
                    <td class="px-4 py-3">{{ $product->category->name ?? '—' }}</td>
                    <td class="px-4 py-3">${{ number_format($product->price, 0, ',', '.') }}</td>
                    <td class="px-4 py-3">
                        <span class="px-2 py-1 text-xs rounded {{ $product->is_active ? 'bg-green-100 text-green-800' : 'bg-slate-100 text-slate-600' }}">{{ $product->is_active ? 'Activo' : 'Inactivo' }}</span>
                    </td>
                    <td class="px-4 py-3 text-right">
                        <a href="{{ route('admin.products.edit', $product) }}" class="text-amber-600 hover:underline mr-2">Editar</a>
                        <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="inline" onsubmit="return confirm('¿Eliminar este producto?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-4 py-8 text-center text-slate-500">No hay productos.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-4 py-3 border-t">{{ $products->links() }}</div>
</div>
@endsection
