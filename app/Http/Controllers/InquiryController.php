<?php

namespace App\Http\Controllers;

use App\Models\Inquiry;
use Illuminate\Http\Request;

class InquiryController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'telefono' => 'nullable|string|max:20',
            'interes' => 'required|string|max:255',
            'mensaje' => 'required|string|min:10|max:2000',
            'type' => 'nullable|string|in:contact,pqrs,quote',
        ], [], [
            'nombre' => 'Nombre',
            'email' => 'Correo electrónico',
            'mensaje' => 'Mensaje',
        ]);

        Inquiry::create([
            'name' => $validated['nombre'],
            'email' => $validated['email'],
            'phone' => $validated['telefono'] ?? null,
            'subject' => 'Interés: ' . $validated['interes'],
            'message' => $validated['mensaje'],
            'type' => $request->input('type', 'contact'),
            'source' => 'web_contact',
            'status' => 'pending',
        ]);

        return back()->with('success', 'Gracias por contactarnos. Tu mensaje ha sido enviado y pronto nos comunicaremos contigo.');
    }

    public function storeJson(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'telefono' => 'nullable|string|max:20',
            'interes' => 'required|string|max:255',
            'mensaje' => 'required|string|min:10|max:2000',
        ]);

        Inquiry::create([
            'name' => $validated['nombre'],
            'email' => $validated['email'],
            'phone' => $validated['telefono'] ?? null,
            'subject' => 'Interés: ' . $validated['interes'],
            'message' => $validated['mensaje'],
            'type' => 'contact',
            'source' => 'web_contact',
            'status' => 'pending',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Gracias por contactarnos. Tu mensaje ha sido enviado.',
        ]);
    }

    public function storePqrs(Request $request)
    {
        $validated = $request->validate([
            'tipo_solicitud' => 'required|string|in:peticion,queja,reclamo,sugerencia,denuncia',
            'nombre' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'telefono' => 'required|string|max:20',
            'identificacion' => 'nullable|string|max:50',
            'ciudad' => 'nullable|string|max:100',
            'mensaje' => 'required|string|min:10|max:5000',
        ], [], [
            'tipo_solicitud' => 'tipo de solicitud',
            'nombre' => 'nombre completo',
            'mensaje' => 'descripción',
        ]);

        $extra = [];
        if (!empty($validated['identificacion'])) {
            $extra[] = 'Identificación: ' . $validated['identificacion'];
        }
        if (!empty($validated['ciudad'])) {
            $extra[] = 'Ciudad: ' . $validated['ciudad'];
        }
        $message = $validated['mensaje'];
        if (count($extra) > 0) {
            $message .= "\n\n" . implode('. ', $extra);
        }

        Inquiry::create([
            'name' => $validated['nombre'],
            'email' => $validated['email'],
            'phone' => $validated['telefono'],
            'subject' => 'PQRS: ' . ucfirst($validated['tipo_solicitud']),
            'message' => $message,
            'type' => 'pqrs',
            'source' => 'web_pqrs',
            'status' => 'pending',
        ]);

        return redirect()->route('pqrs')->with('success', 'Tu solicitud PQRS ha sido registrada. Te responderemos a la brevedad.');
    }
}
