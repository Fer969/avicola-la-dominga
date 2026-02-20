@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold">Archivos para Personal Autorizado</h2>
                    <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm font-semibold uppercase">Acceso Autorizado</span>
                </div>

                <p class="mb-8 text-gray-600">Bienvenido a la sección exclusiva de documentos. Aquí encontrarás archivos técnicos, protocolos y material interno de Avícola La Dominga.</p>

                @if(empty($fileList))
                    <div class="bg-gray-50 rounded-lg p-10 text-center border-2 border-dashed border-gray-200">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-3-3v6m-9 1V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z" />
                        </svg>
                        <p class="mt-4 text-gray-500">No hay archivos disponibles en este momento.</p>
                    </div>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($fileList as $file)
                            <div class="border rounded-xl p-4 hover:shadow-lg transition-shadow bg-gray-50 flex items-center justify-between">
                                <div class="flex items-center space-x-4">
                                    <div class="p-3 bg-red-100 rounded-lg text-red-600">
                                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z" />
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-800 truncate w-40" title="{{ $file }}">{{ $file }}</p>
                                        <p class="text-xs text-gray-500">Documento PDF</p>
                                    </div>
                                </div>
                                <a href="{{ route('files.download', $file) }}" class="p-2 bg-indigo-600 text-white rounded-full hover:bg-indigo-700 transition-colors shadow-md">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a2 2 0 002 2h12a2 2 0 002-2v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                    </svg>
                                </a>
                            </div>
                        @endforeach
                    </div>
                @endif

                <div class="mt-12 pt-6 border-t border-gray-100 flex justify-between items-center">
                    <p class="text-sm text-gray-500">Si necesitas asistencia adicional, por favor contacta al departamento de sistemas.</p>
                    <a href="{{ route('home') }}" class="text-indigo-600 hover:text-indigo-900 font-medium">Volver al Dashboard</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
