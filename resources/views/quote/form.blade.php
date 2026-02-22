@extends('layouts.app')

@section('title', 'Solicitar cotización - Avícola La Dominga')
@section('navbar')
    @include('components.navbar')
@endsection
@section('content')
<section class="quote-section">
    <div class="container quote-container">
        <header class="quote-header">
            <h1 class="quote-title">Solicitar cotización</h1>
            <p class="quote-subtitle">Indica los productos y cantidades que te interesan. Nos pondremos en contacto contigo a la brevedad.</p>
        </header>

        @if(session('quote_success'))
            <div class="quote-alert quote-alert--success" role="alert">
                {{ session('quote_message', 'Tu solicitud ha sido enviada correctamente.') }}
            </div>
        @endif
        @if($errors->any())
            <div class="quote-alert quote-alert--error" role="alert">
                <strong>Revisa los siguientes datos:</strong>
                <ul>
                    @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('quote.store') }}" method="POST" class="quote-form">
            @csrf

            <div class="quote-block">
                <h2 class="quote-block-title">Tus datos</h2>
                <div class="quote-grid">
                    <div class="quote-field">
                        <label for="customer_name">Nombre completo <span class="required">*</span></label>
                        <input type="text" name="customer_name" id="customer_name" value="{{ old('customer_name', auth()->user()->name ?? '') }}" required placeholder="Ej: Juan Pérez">
                    </div>
                    <div class="quote-field">
                        <label for="customer_email">Correo electrónico <span class="required">*</span></label>
                        <input type="email" name="customer_email" id="customer_email" value="{{ old('customer_email', auth()->user()->email ?? '') }}" required placeholder="correo@ejemplo.com">
                    </div>
                    <div class="quote-field">
                        <label for="customer_phone">Teléfono</label>
                        <input type="tel" name="customer_phone" id="customer_phone" value="{{ old('customer_phone') }}" placeholder="Ej: 320 352 0121">
                    </div>
                </div>
            </div>

            <div class="quote-block quote-block--products">
                <h2 class="quote-block-title">Productos (opcional)</h2>
                <p class="quote-block-desc">Si ya sabes qué productos necesitas, indica la cantidad. También puedes dejar todo en 0 y escribir tu mensaje más abajo.</p>
                <div class="quote-products">
                    @php $preselected = (int) request('product'); @endphp
                    @foreach($products as $index => $product)
                        <div class="quote-product-row">
                            <div class="quote-product-info">
                                <span class="quote-product-name">{{ $product->name }}</span>
                                <span class="quote-product-price">${{ number_format($product->price, 0, ',', '.') }}</span>
                            </div>
                            <div class="quote-product-qty">
                                <input type="number" name="products[{{ $index }}][quantity]" value="{{ $preselected === $product->id ? 1 : 0 }}" min="0" max="9999" aria-label="Cantidad {{ $product->name }}">
                                <input type="hidden" name="products[{{ $index }}][product_id]" value="{{ $product->id }}">
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="quote-block">
                <label for="message" class="quote-block-title">Mensaje o indicaciones adicionales</label>
                <textarea name="message" id="message" rows="4" placeholder="Ej: Necesito cotización para restaurante, entrega en Neiva, pedido recurrente...">{{ old('message') }}</textarea>
            </div>

            <div class="quote-submit">
                <button type="submit" class="btn-quote-submit">Enviar solicitud de cotización</button>
            </div>
        </form>
    </div>
</section>
@endsection
