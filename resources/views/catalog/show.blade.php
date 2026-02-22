@extends('layouts.app')

@section('title', $product->name . ' - Avícola La Dominga')
@section('navbar')
    @include('components.navbar')
@endsection
@section('content')
<section class="products-section" style="padding: 4rem 0;">
    <div class="container">
        <a href="{{ route('catalog.index') }}" class="nav-link" style="display:inline-block;margin-bottom:1rem;">← Volver al catálogo</a>
        <div class="product-row animar izquierda">
            <div class="product-visual">
                @if($product->image_url_display)
                    <img src="{{ $product->image_url_display }}" alt="{{ $product->name }}" class="product-main-img" loading="lazy">
                @else
                    <div class="product-main-img" style="background:#f0f0f0;min-height:300px;"></div>
                @endif
            </div>
            <div class="product-content">
                <div class="product-tagline">{{ $product->category->name ?? 'Producto' }}</div>
                <h1 class="section-title" style="margin-bottom:0.5rem;">{{ $product->name }}</h1>
                <p class="product-price" style="font-size:1.5rem;">${{ number_format($product->price, 0, ',', '.') }}</p>
                <p>{{ $product->description }}</p>
                <div class="product-actions">
                    <a href="{{ route('quote.form') }}?product={{ $product->id }}" class="btn-product btn-product--primary">Solicitar cotización</a>
                    <a href="{{ route('home') }}#contacto" class="btn-product btn-product--secondary">Contactar</a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
