@extends('layouts.admin')

@section('title', 'Editar solicitud')

@section('content')
<div class="mb-6">
    <a href="{{ route('admin.inquiries.show', $inquiry) }}" class="text-amber-600 hover:underline">← Solicitud #{{ $inquiry->id }}</a>
    <h1 class="text-2xl font-bold text-slate-800 mt-2">Cambiar estado</h1>
</div>

<form action="{{ route('admin.inquiries.update', $inquiry) }}" method="POST" class="bg-white rounded-lg shadow p-6 max-w-md">
    @csrf
    @method('PUT')
    <div class="mb-4">
        <label for="status" class="block text-sm font-medium text-slate-700 mb-1">Estado *</label>
        <select name="status" id="status" class="w-full rounded border-slate-300">
            @foreach(['pending','in_review','resolved','closed'] as $s)
                <option value="{{ $s }}" {{ old('status', $inquiry->status) == $s ? 'selected' : '' }}>{{ $s }}</option>
            @endforeach
        </select>
        @error('status')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
    </div>
    <button type="submit" class="px-4 py-2 bg-amber-600 text-white rounded hover:bg-amber-700">Guardar</button>
</form>
@endsection
