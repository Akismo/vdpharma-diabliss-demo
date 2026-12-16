@extends('layouts.app')

@section('title', 'Recettes au Diabliss — boissons et petits déjeuners | VD Pharma')

@section('description', 'Trois recettes simples au Diabliss : infusion gingembre-cannelle, yaourt aux fruits et bouillie de mil. Quantités et apports en glucides indiqués.')

@section('content')
<section class="page-hero">
    <div class="container-x">
        <nav class="breadcrumb" aria-label="Fil d’Ariane">
            <a href="{{ route('home') }}">Accueil</a>
            <span class="breadcrumb__sep" aria-hidden="true">/</span>
            <span aria-current="page">Recettes</span>
        </nav>
        <div class="page-hero__inner">
            <span class="eyebrow">Recettes</span>
            <h1 class="h1">Trois façons simples d’utiliser Diabliss</h1>
            <p class="lead">
                Des préparations courtes, avec une portion de Diabliss clairement indiquée.
                Les glucides des autres ingrédients restent à prendre en compte.
            </p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container-x">
        @if ($recipes->isEmpty())
            <div class="empty-state">
                <p>Les recettes seront publiées prochainement.</p>
            </div>
        @else
            <div class="usecase-grid">
                @foreach ($recipes as $recipe)
                    <article class="usecase">
                        @if ($recipe->image_url)
                            <div class="ingredient-photo" style="margin:-0.5rem -0.4rem 0.4rem;">
                                <img src="{{ $recipe->image_url }}" alt="{{ $recipe->title }}" width="700" height="700" loading="lazy">
                            </div>
                        @endif
                        <span class="usecase__n">{{ $recipe->duration_label }}</span>
                        <h2 class="h3" style="margin:0;">
                            <a href="{{ route('recipes.show', $recipe) }}">{{ $recipe->title }}</a>
                        </h2>
                        <p>{{ $recipe->excerpt }}</p>
                        <a class="link-arrow" href="{{ route('recipes.show', $recipe) }}">Voir la recette</a>
                    </article>
                @endforeach
            </div>
        @endif

        <div style="margin-top:2rem;">
            @include('partials.warning')
        </div>
    </div>
</section>
@endsection
