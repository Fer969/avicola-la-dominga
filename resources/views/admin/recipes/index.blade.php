@extends('layouts.admin')

@section('title', 'Recetas')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-slate-800">Recetas</h1>
    <a href="{{ route('admin.recipes.create') }}" class="px-4 py-2 bg-amber-600 text-white rounded hover:bg-amber-700">Nueva receta</a>
</div>

<form method="GET" class="mb-4 flex gap-2">
    <input type="text" name="q" value="{{ request('q') }}" placeholder="Buscar por título..." class="rounded border-slate-300">
    <select name="published" class="rounded border-slate-300">
        <option value="">Todas</option>
        <option value="1" {{ request('published') === '1' ? 'selected' : '' }}>Publicadas</option>
        <option value="0" {{ request('published') === '0' ? 'selected' : '' }}>No publicadas</option>
    </select>
    <button type="submit" class="px-3 py-1 bg-slate-200 rounded">Filtrar</button>
</form>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="min-w-full divide-y divide-slate-200">
        <thead class="bg-slate-50">
            <tr>
                <th class="px-4 py-3 text-left text-xs font-medium text-slate-600 uppercase">Imagen</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-slate-600 uppercase">Título</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-slate-600 uppercase">Estado</th>
                <th class="px-4 py-3 text-right text-xs font-medium text-slate-600 uppercase">Acciones</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200">
            @forelse($recipes as $recipe)
                <tr>
                    <td class="px-4 py-3">
                        @if($recipe->image_url_display)
                            <img src="{{ $recipe->image_url_display }}" alt="" class="w-12 h-12 object-cover rounded">
                        @else
                            <span class="text-slate-400">—</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 font-medium">{{ $recipe->title }}</td>
                    <td class="px-4 py-3">
                        <span class="px-2 py-1 text-xs rounded {{ $recipe->is_published ? 'bg-green-100 text-green-800' : 'bg-slate-100 text-slate-600' }}">{{ $recipe->is_published ? 'Publicada' : 'Borrador' }}</span>
                    </td>
                    <td class="px-4 py-3 text-right">
                        <a href="{{ route('admin.recipes.edit', $recipe) }}" class="text-amber-600 hover:underline mr-2">Editar</a>
                        <form action="{{ route('admin.recipes.destroy', $recipe) }}" method="POST" class="inline" onsubmit="return confirm('¿Eliminar esta receta?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="px-4 py-8 text-center text-slate-500">No hay recetas.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-4 py-3 border-t">{{ $recipes->links() }}</div>
</div>
@endsection
