@extends('layouts.admin')

@section('title', 'Editar receta')

@section('content')
<div class="mb-6">
    <a href="{{ route('admin.recipes.index') }}" class="text-amber-600 hover:underline">← Recetas</a>
    <h1 class="text-2xl font-bold text-slate-800 mt-2">Editar receta</h1>
</div>

<form action="{{ route('admin.recipes.update', $recipe) }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-lg shadow p-6 max-w-2xl">
    @csrf
    @method('PUT')
    <div class="mb-4">
        <label for="title" class="block text-sm font-medium text-slate-700 mb-1">Título *</label>
        <input type="text" name="title" id="title" value="{{ old('title', $recipe->title) }}" required class="w-full rounded border-slate-300">
        @error('title')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
    </div>
    <div class="mb-4">
        <label for="content" class="block text-sm font-medium text-slate-700 mb-1">Contenido *</label>
        <textarea name="content" id="content" rows="10" class="w-full rounded border-slate-300" required>{{ old('content', $recipe->content) }}</textarea>
        @error('content')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
    </div>
    <div class="mb-4">
        <label for="nutritional_info" class="block text-sm font-medium text-slate-700 mb-1">Info nutricional</label>
        <textarea name="nutritional_info" id="nutritional_info" rows="3" class="w-full rounded border-slate-300">{{ old('nutritional_info', $recipe->nutritional_info) }}</textarea>
    </div>
    <div class="mb-4">
        <label for="image" class="block text-sm font-medium text-slate-700 mb-1">Imagen</label>
        @if($recipe->image_url_display)
            <img src="{{ $recipe->image_url_display }}" alt="" class="w-32 h-32 object-cover rounded mb-2">
        @endif
        <input type="file" name="image" id="image" accept="image/*" class="w-full rounded border-slate-300">
        <p class="text-xs text-slate-500 mt-1">Dejar vacío para mantener la actual.</p>
        @error('image')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
    </div>
    <div class="mb-4">
        <label class="inline-flex items-center">
            <input type="checkbox" name="is_published" value="1" {{ old('is_published', $recipe->is_published) ? 'checked' : '' }} class="rounded border-slate-300">
            <span class="ml-2 text-slate-700">Publicada (visible en web)</span>
        </label>
    </div>
    <button type="submit" class="px-4 py-2 bg-amber-600 text-white rounded hover:bg-amber-700">Guardar</button>
</form>
@endsection
