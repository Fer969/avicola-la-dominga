@extends('layouts.admin')

@section('title', 'Editar producto')

@section('content')
<div class="mb-6">
    <a href="{{ route('admin.products.index') }}" class="text-amber-600 hover:underline">← Productos</a>
    <h1 class="text-2xl font-bold text-slate-800 mt-2">Editar producto</h1>
</div>

<form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-lg shadow p-6 max-w-2xl">
    @csrf
    @method('PUT')
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="md:col-span-2">
            <label for="category_id" class="block text-sm font-medium text-slate-700 mb-1">Categoría *</label>
            <select name="category_id" id="category_id" required class="w-full rounded border-slate-300">
                @foreach($categories as $c)
                    <option value="{{ $c->id }}" {{ old('category_id', $product->category_id) == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                @endforeach
            </select>
            @error('category_id')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="name" class="block text-sm font-medium text-slate-700 mb-1">Nombre *</label>
            <input type="text" name="name" id="name" value="{{ old('name', $product->name) }}" required class="w-full rounded border-slate-300">
            @error('name')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="price" class="block text-sm font-medium text-slate-700 mb-1">Precio *</label>
            <input type="number" name="price" id="price" value="{{ old('price', $product->price) }}" min="0" step="0.01" required class="w-full rounded border-slate-300">
            @error('price')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
        </div>
        <div class="md:col-span-2">
            <label for="description" class="block text-sm font-medium text-slate-700 mb-1">Descripción</label>
            <textarea name="description" id="description" rows="3" class="w-full rounded border-slate-300">{{ old('description', $product->description) }}</textarea>
            @error('description')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="stock" class="block text-sm font-medium text-slate-700 mb-1">Stock</label>
            <input type="number" name="stock" id="stock" value="{{ old('stock', $product->stock) }}" min="0" class="w-full rounded border-slate-300">
            @error('stock')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="image" class="block text-sm font-medium text-slate-700 mb-1">Imagen</label>
            @if($product->image_url_display)
                <img src="{{ $product->image_url_display }}" alt="" class="w-20 h-20 object-cover rounded mb-2">
            @endif
            <input type="file" name="image" id="image" accept="image/*" class="w-full rounded border-slate-300">
            <p class="text-xs text-slate-500 mt-1">Dejar vacío para mantener la actual.</p>
            @error('image')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
        </div>
        <div class="md:col-span-2">
            <label class="inline-flex items-center">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $product->is_active) ? 'checked' : '' }} class="rounded border-slate-300">
                <span class="ml-2 text-slate-700">Producto activo (visible en catálogo)</span>
            </label>
        </div>
    </div>
    <div class="mt-4">
        <button type="submit" class="px-4 py-2 bg-amber-600 text-white rounded hover:bg-amber-700">Guardar</button>
    </div>
</form>
@endsection
