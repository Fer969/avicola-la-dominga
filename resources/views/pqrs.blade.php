@extends('layouts.app')

@section('title', 'Quejas y Reclamos - Avícola La Dominga')

@section('navbar')
    @include('components.navbar')
@endsection

@section('body_class', 'pqrs-page')

@section('content')
    <!-- PQRS Hero Header -->
    <section class="pqrs-header">
        <div class="container">
            <h1 class="animar fade">PQRSD</h1>
            <p class="animar fade">(Peticiones, Quejas, Reclamos, Sugerencias y Denuncias)</p>
        </div>
    </section>

    <!-- PQRS Form Section -->
    <section class="pqrs-section">
        <div class="container">
            <div class="pqrs-container fade-in-element">
                <div class="pqrs-intro">
                    <h2>Estamos para escucharte</h2>
                    <p>En <strong>Avícola La Dominga</strong>, tu opinión es fundamental para mejorar nuestros procesos.
                        Si tienes alguna inquietud, sugerencia o reclamación, por favor completa el siguiente
                        formulario.</p>
                </div>

                @if(session('success'))
                    <div class="fade-in-element" style="padding:1rem;background:#d4edda;border:1px solid #c3e6cb;border-radius:8px;margin-bottom:1.5rem;">
                        {{ session('success') }}
                    </div>
                @endif
                @if($errors->any())
                    <div class="fade-in-element" style="padding:1rem;background:#f8d7da;border:1px solid #f5c6cb;border-radius:8px;margin-bottom:1.5rem;">
                        <ul style="margin:0;padding-left:1.2rem;">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                    </div>
                @endif

                <form class="pqrs-form" id="pqrsForm" action="{{ route('inquiry.store.pqrs') }}" method="POST">
                    @csrf
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="tipo_solicitud">Tipo de Solicitud *</label>
                            <select name="tipo_solicitud" id="tipo_solicitud" required>
                                <option value="">Selecciona una opción</option>
                                <option value="peticion" {{ old('tipo_solicitud') === 'peticion' ? 'selected' : '' }}>Petición</option>
                                <option value="queja" {{ old('tipo_solicitud') === 'queja' ? 'selected' : '' }}>Queja</option>
                                <option value="reclamo" {{ old('tipo_solicitud') === 'reclamo' ? 'selected' : '' }}>Reclamo</option>
                                <option value="sugerencia" {{ old('tipo_solicitud') === 'sugerencia' ? 'selected' : '' }}>Sugerencia</option>
                                <option value="denuncia" {{ old('tipo_solicitud') === 'denuncia' ? 'selected' : '' }}>Denuncia</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="nombre">Nombre Completo *</label>
                            <input type="text" name="nombre" id="nombre" placeholder="Ingresa tu nombre" value="{{ old('nombre') }}" required>
                        </div>

                        <div class="form-group">
                            <label for="identificacion">Número de Identificación</label>
                            <input type="text" name="identificacion" id="identificacion" placeholder="C.C / NIT" value="{{ old('identificacion') }}">
                        </div>

                        <div class="form-group">
                            <label for="email">Correo Electrónico *</label>
                            <input type="email" name="email" id="email" placeholder="correo@ejemplo.com" value="{{ old('email') }}" required>
                        </div>

                        <div class="form-group">
                            <label for="telefono">Teléfono de Contacto *</label>
                            <input type="tel" name="telefono" id="telefono" placeholder="Número de celular" value="{{ old('telefono') }}" required>
                        </div>

                        <div class="form-group">
                            <label for="ciudad">Ciudad / Municipio</label>
                            <input type="text" name="ciudad" id="ciudad" placeholder="Ej: Neiva" value="{{ old('ciudad') }}">
                        </div>
                    </div>

                    <div class="form-group full-width">
                        <label for="mensaje">Descripción de la Petición, Reclamo o Queja *</label>
                        <textarea name="mensaje" id="mensaje" rows="8"
                            placeholder="Escribe aquí de manera detallada tu solicitud..." required>{{ old('mensaje') }}</textarea>
                    </div>

                    <div class="form-group checkbox-group">
                        <label class="checkbox-label">
                            <input type="checkbox" name="terminos" required>
                            <span class="checkbox-text">Acepto el tratamiento de mis datos personales según la política
                                de privacidad de Avícola La Dominga.</span>
                        </label>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary" id="pqrsSubmitBtn">Enviar PQRS</button>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection
