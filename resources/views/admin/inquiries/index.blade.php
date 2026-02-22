@extends('layouts.admin')

@section('title', 'Solicitudes')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-slate-800">Solicitudes (CRM)</h1>
    <p class="text-slate-600">Contacto, PQRS y cotizaciones desde la web</p>
</div>

<form method="GET" class="mb-4 flex flex-wrap gap-2">
    <select name="type" class="rounded border-slate-300">
        <option value="">Todos los tipos</option>
        <option value="contact" {{ request('type') === 'contact' ? 'selected' : '' }}>Contacto</option>
        <option value="pqrs" {{ request('type') === 'pqrs' ? 'selected' : '' }}>PQRS</option>
        <option value="quote" {{ request('type') === 'quote' ? 'selected' : '' }}>Cotización</option>
    </select>
    <select name="status" class="rounded border-slate-300">
        <option value="">Todos los estados</option>
        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pendiente</option>
        <option value="in_review" {{ request('status') === 'in_review' ? 'selected' : '' }}>En revisión</option>
        <option value="resolved" {{ request('status') === 'resolved' ? 'selected' : '' }}>Resuelto</option>
        <option value="closed" {{ request('status') === 'closed' ? 'selected' : '' }}>Cerrado</option>
    </select>
    <button type="submit" class="px-3 py-1 bg-slate-200 rounded">Filtrar</button>
</form>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="min-w-full divide-y divide-slate-200">
        <thead class="bg-slate-50">
            <tr>
                <th class="px-4 py-3 text-left text-xs font-medium text-slate-600 uppercase">Fecha</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-slate-600 uppercase">Nombre / Email</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-slate-600 uppercase">Asunto</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-slate-600 uppercase">Tipo</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-slate-600 uppercase">Estado</th>
                <th class="px-4 py-3 text-right text-xs font-medium text-slate-600 uppercase">Acciones</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200">
            @forelse($inquiries as $inquiry)
                <tr>
                    <td class="px-4 py-3 text-slate-600">{{ $inquiry->created_at->format('d/m/Y H:i') }}</td>
                    <td class="px-4 py-3">
                        <strong>{{ $inquiry->name }}</strong>
                        <span class="text-slate-500 text-sm block">{{ $inquiry->email }}</span>
                    </td>
                    <td class="px-4 py-3">{{ Str::limit($inquiry->subject, 50) }}</td>
                    <td class="px-4 py-3"><span class="px-2 py-1 text-xs rounded bg-slate-100">{{ $inquiry->type }}</span></td>
                    <td class="px-4 py-3">
                        <span class="px-2 py-1 text-xs rounded {{ $inquiry->status === 'pending' ? 'bg-amber-100 text-amber-800' : 'bg-slate-100 text-slate-600' }}">{{ $inquiry->status }}</span>
                    </td>
                    <td class="px-4 py-3 text-right">
                        <a href="{{ route('admin.inquiries.show', $inquiry) }}" class="text-amber-600 hover:underline">Ver</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-4 py-8 text-center text-slate-500">No hay solicitudes.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-4 py-3 border-t">{{ $inquiries->links() }}</div>
</div>
@endsection
