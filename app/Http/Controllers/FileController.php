<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class FileController extends Controller
{
    /**
     * Display a listing of the files for authorized personnel.
     */
    public function index()
    {
        $user = Auth::user();

        // Si el usuario no es admin o autorizado, lo enviamos a una página de "Solicitar Acceso"
        if (!in_array($user->role, ['admin', 'authorized'])) {
            return view('files.no-access');
        }

        // Lista de archivos en storage/app/private_files
        $files = Storage::disk('local')->files('private_files');
        
        // Limpiamos los nombres para mostrar
        $fileList = array_map(function($path) {
            return basename($path);
        }, $files);

        return view('files.index', compact('fileList'));
    }

    /**
     * Download a specific file.
     */
    public function download(string $filename)
    {
        $user = Auth::user();

        if (!in_array($user->role, ['admin', 'authorized'])) {
            abort(403, 'No tienes permiso para descargar este archivo.');
        }

        $path = "private_files/{$filename}";

        if (!Storage::disk('local')->exists($path)) {
            abort(404, 'Archivo no encontrado.');
        }

        return Storage::disk('local')->download($path);
    }

    /**
     * Request access (Updates status or sends notification)
     * For now, we'll just send a placeholder response or update a field if we had one.
     */
    public function requestAccess()
    {
        // Aquí podrías enviar un correo al admin o marcar un campo 'access_requested' en la BD
        // Por ahora, solo mostraremos un mensaje indicando que la solicitud fue enviada.
        return back()->with('status', 'Tu solicitud de acceso ha sido enviada al administrador.');
    }
}
