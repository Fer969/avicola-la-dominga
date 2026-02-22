@extends('layouts.app')

@section('title', 'Contacto - Avícola La Dominga')
@section('navbar')
    @include('components.navbar')
@endsection
@section('content')
<section class="contact-section" style="padding: 4rem 0;">
    <div class="container">
        <h1 class="section-title">Contáctanos</h1>
        <p class="section-subtitle">Estamos aquí para atenderte</p>

        @if(session('success'))
            <div class="alert alert-success" style="padding:1rem;background:#d4edda;border:1px solid #c3e6cb;border-radius:8px;margin-bottom:1.5rem;">
                {{ session('success') }}
            </div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger" style="padding:1rem;background:#f8d7da;border:1px solid #f5c6cb;border-radius:8px;margin-bottom:1.5rem;">
                <ul style="margin:0;padding-left:1.2rem;">
                    @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
                </ul>
            </div>
        @endif

        <div class="contact-content">
            <div class="contact-info fade-in-element">
                <div class="contact-card">
                    <div class="contact-icon">📍</div>
                    <h3>Dirección</h3>
                    <p>Avícola La Dominga</p>
                </div>
                <div class="contact-card">
                    <div class="contact-icon">📞</div>
                    <h3>Teléfono y WhatsApp</h3>
                    <p><a href="https://wa.me/573203520121" target="_blank">+57 320 352 0121</a></p>
                </div>
                <div class="contact-card">
                    <div class="contact-icon">✉️</div>
                    <h3>Email</h3>
                    <p>comercial@ladominga.com.co</p>
                </div>
            </div>
            <div class="contact-form-container fade-in-element">
                <form class="contact-form" action="{{ route('inquiry.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="type" value="contact">
                    <div class="form-group">
                        <input type="text" name="nombre" placeholder="Nombre completo" value="{{ old('nombre') }}" required>
                    </div>
                    <div class="form-group">
                        <input type="email" name="email" placeholder="Correo electrónico" value="{{ old('email') }}" required>
                    </div>
                    <div class="form-group">
                        <input type="tel" name="telefono" placeholder="Teléfono" value="{{ old('telefono') }}">
                    </div>
                    <div class="form-group">
                        <select name="interes" required>
                            <option value="">Seleccione su interés</option>
                            <option value="huevos" {{ old('interes') === 'huevos' ? 'selected' : '' }}>Huevos</option>
                            <option value="germinga" {{ old('interes') === 'germinga' ? 'selected' : '' }}>Germinga Compost</option>
                            <option value="otro" {{ old('interes') === 'otro' ? 'selected' : '' }}>Otro</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <textarea name="mensaje" rows="5" placeholder="Mensaje" required>{{ old('mensaje') }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-primary btn-full">Enviar mensaje</button>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
