@extends('layouts.app')

@section('title', 'Catálogo de productos - Avícola La Dominga')
@section('navbar')
    @include('components.navbar')
@endsection
@section('content')
<section class="products-section" style="padding: 4rem 0;">
    <div class="container">
        <h1 class="section-title">Nuestros Productos</h1>
        <p class="section-subtitle">Calidad superior en cada presentación</p>

        <div class="products-grid">
            @forelse($products as $product)
                <div class="product-row animar izquierda">
                    <div class="product-visual">
                        <span class="product-bg-text">{{ strtoupper(Str::limit($product->category->name ?? 'PRO', 4)) }}</span>
                        @if($product->image_url_display)
                            <img src="{{ $product->image_url_display }}" alt="{{ $product->name }}" class="product-main-img" loading="lazy">
                        @else
                            <div class="product-main-img" style="background:#f0f0f0;min-height:200px;"></div>
                        @endif
                    </div>
                    <div class="product-content">
                        <div class="product-tagline">{{ $product->category->name ?? 'Producto' }}</div>
                        <h3>{{ $product->name }}</h3>
                        <p>{{ Str::limit($product->description, 120) }}</p>
                        <p class="product-price">${{ number_format($product->price, 0, ',', '.') }}</p>
                        <div class="product-actions">
                            <a href="{{ route('catalog.show', $product) }}" class="btn-product btn-product--secondary">Ver detalle</a>
                            <a href="{{ route('quote.form') }}?product={{ $product->id }}" class="btn-product btn-product--primary">Solicitar cotización</a>
                        </div>
                    </div>
                </div>
            @empty
                <p class="section-subtitle">Próximamente más productos.</p>
            @endforelse
        </div>
    </div>
</section>
@endsection
