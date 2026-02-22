@extends('layouts.app')

@section('title', 'Recetas - Avícola La Dominga')
@section('navbar')
    @include('components.navbar')
@endsection
@section('content')
<section class="recipes-section" style="padding: 4rem 0;">
    <div class="container">
        <h1 class="section-title">Recetas con Nuestros Huevos</h1>
        <p class="section-subtitle">Disfruta de platillos nutritivos para toda la familia</p>

        <div class="recipes-grid">
            @forelse($recipes as $recipe)
                <div class="recipe-card stagger-entrance">
                    <div class="recipe-image">
                        @if($recipe->image_url_display)
                            <img src="{{ $recipe->image_url_display }}" alt="{{ $recipe->title }}" loading="lazy">
                        @else
                            <div style="background:#e8e8e8;min-height:200px;"></div>
                        @endif
                    </div>
                    <div class="recipe-info">
                        <h3>{{ $recipe->title }}</h3>
                        <p>{{ Str::limit(strip_tags($recipe->content), 120) }}</p>
                        @if($recipe->nutritional_info)
                            <div class="recipe-stats">{{ Str::limit($recipe->nutritional_info, 80) }}</div>
                        @endif
                        <a href="{{ route('recipes.show', $recipe) }}" class="btn-recipe">Ver receta</a>
                    </div>
                </div>
            @empty
                <p class="section-subtitle">Próximamente más recetas.</p>
            @endforelse
        </div>
        <div class="mt-4" style="margin-top:2rem;">{{ $recipes->links() }}</div>
    </div>
</section>
@endsection
