@extends('layouts.admin')

@section('title', 'Editar categoría')

@section('content')
<div class="mb-6">
    <a href="{{ route('admin.categories.index') }}" class="text-amber-600 hover:underline">← Categorías</a>
    <h1 class="text-2xl font-bold text-slate-800 mt-2">Editar categoría</h1>
</div>

<form action="{{ route('admin.categories.update', $category) }}" method="POST" class="bg-white rounded-lg shadow p-6 max-w-lg">
    @csrf
    @method('PATCH')
    <div class="mb-4">
        <label for="name" class="block text-sm font-medium text-slate-700 mb-1">Nombre *</label>
        <input type="text" name="name" id="name" value="{{ old('name', $category->name) }}" required class="w-full rounded border-slate-300">
        @error('name')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
    </div>
    <div class="mb-4">
        <label for="description" class="block text-sm font-medium text-slate-700 mb-1">Descripción</label>
        <textarea name="description" id="description" rows="3" class="w-full rounded border-slate-300">{{ old('description', $category->description) }}</textarea>
        @error('description')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
    </div>
    <button type="submit" class="px-4 py-2 bg-amber-600 text-white rounded hover:bg-amber-700">Guardar</button>
</form>
@endsection
