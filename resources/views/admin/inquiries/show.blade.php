@extends('layouts.admin')

@section('title', 'Solicitud #' . $inquiry->id)

@section('content')
<div class="mb-6">
    <a href="{{ route('admin.inquiries.index') }}" class="text-amber-600 hover:underline">← Solicitudes</a>
    <h1 class="text-2xl font-bold text-slate-800 mt-2">Solicitud #{{ $inquiry->id }}</h1>
</div>

<div class="bg-white rounded-lg shadow p-6 max-w-3xl">
    <dl class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
        <div>
            <dt class="text-sm text-slate-500">Nombre</dt>
            <dd class="font-medium">{{ $inquiry->name }}</dd>
        </div>
        <div>
            <dt class="text-sm text-slate-500">Email</dt>
            <dd><a href="mailto:{{ $inquiry->email }}" class="text-amber-600 hover:underline">{{ $inquiry->email }}</a></dd>
        </div>
        <div>
            <dt class="text-sm text-slate-500">Teléfono</dt>
            <dd>{{ $inquiry->phone ?? '—' }}</dd>
        </div>
        <div>
            <dt class="text-sm text-slate-500">Tipo / Origen</dt>
            <dd><span class="px-2 py-1 text-xs rounded bg-slate-100">{{ $inquiry->type }}</span> @if($inquiry->source)<span class="text-slate-500 text-sm">({{ $inquiry->source }})</span>@endif</dd>
        </div>
        <div>
            <dt class="text-sm text-slate-500">Estado</dt>
            <dd><span class="px-2 py-1 text-xs rounded {{ $inquiry->status === 'pending' ? 'bg-amber-100 text-amber-800' : 'bg-slate-100' }}">{{ $inquiry->status }}</span></dd>
        </div>
        <div>
            <dt class="text-sm text-slate-500">Fecha</dt>
            <dd>{{ $inquiry->created_at->format('d/m/Y H:i') }}</dd>
        </div>
    </dl>
    <div class="border-t pt-4">
        <dt class="text-sm text-slate-500 mb-1">Asunto</dt>
        <dd class="font-medium">{{ $inquiry->subject }}</dd>
    </div>
    <div class="mt-4">
        <dt class="text-sm text-slate-500 mb-1">Mensaje</dt>
        <dd class="whitespace-pre-wrap bg-slate-50 p-4 rounded">{{ $inquiry->message }}</dd>
    </div>

    <div class="mt-6 flex gap-4">
        <a href="{{ route('admin.inquiries.edit', $inquiry) }}" class="px-4 py-2 bg-amber-600 text-white rounded hover:bg-amber-700">Cambiar estado</a>
        <form action="{{ route('admin.inquiries.destroy', $inquiry) }}" method="POST" class="inline" onsubmit="return confirm('¿Eliminar esta solicitud?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="px-4 py-2 bg-red-100 text-red-700 rounded hover:bg-red-200">Eliminar</button>
        </form>
    </div>
</div>
@endsection
