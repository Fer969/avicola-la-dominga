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

                <form class="pqrs-form" id="pqrsForm">
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="tipo_solicitud">Tipo de Solicitud *</label>
                            <select name="tipo_solicitud" id="tipo_solicitud" required>
                                <option value="">Selecciona una opción</option>
                                <option value="peticion">Petición</option>
                                <option value="queja">Queja</option>
                                <option value="reclamo">Reclamo</option>
                                <option value="sugerencia">Sugerencia</option>
                                <option value="denuncia">Denuncia</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="nombre">Nombre Completo *</label>
                            <input type="text" name="nombre" id="nombre" placeholder="Ingresa tu nombre" required>
                        </div>

                        <div class="form-group">
                            <label for="identificacion">Número de Identificación</label>
                            <input type="text" name="identificacion" id="identificacion" placeholder="C.C / NIT">
                        </div>

                        <div class="form-group">
                            <label for="email">Correo Electrónico *</label>
                            <input type="email" name="email" id="email" placeholder="correo@ejemplo.com" required>
                        </div>

                        <div class="form-group">
                            <label for="telefono">Teléfono de Contacto *</label>
                            <input type="tel" name="telefono" id="telefono" placeholder="Número de celular" required>
                        </div>

                        <div class="form-group">
                            <label for="ciudad">Ciudad / Municipio</label>
                            <input type="text" name="ciudad" id="ciudad" placeholder="Ej: Neiva">
                        </div>
                    </div>

                    <div class="form-group full-width">
                        <label for="mensaje">Descripción de la Petición, Reclamo o Queja *</label>
                        <textarea name="mensaje" id="mensaje" rows="8"
                            placeholder="Escribe aquí de manera detallada tu solicitud..." required></textarea>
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
