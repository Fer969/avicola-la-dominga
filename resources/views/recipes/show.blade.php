@extends('layouts.app')

@section('title', $recipe->title . ' - Avícola La Dominga')
@section('navbar')
    @include('components.navbar')
@endsection
@section('content')
<section class="recipes-section" style="padding: 4rem 0;">
    <div class="container" style="max-width: 800px;">
        <a href="{{ route('recipes.index') }}" class="nav-link" style="display:inline-block;margin-bottom:1rem;">← Volver a recetas</a>
        <h1 class="section-title">{{ $recipe->title }}</h1>
        @if($recipe->image_url_display)
            <img src="{{ $recipe->image_url_display }}" alt="{{ $recipe->title }}" class="product-main-img" style="width:100%;max-height:400px;object-fit:cover;border-radius:8px;margin:1rem 0;">
        @endif
        @if($recipe->nutritional_info)
            <div class="card" style="padding:1rem;margin-bottom:1.5rem;background:#f8f8f8;">
                <strong>Información nutricional:</strong> {{ $recipe->nutritional_info }}
            </div>
        @endif
        <div class="recipe-content" style="line-height:1.7;">
            {!! nl2br(e($recipe->content)) !!}
        </div>
    </div>
</section>
@endsection
