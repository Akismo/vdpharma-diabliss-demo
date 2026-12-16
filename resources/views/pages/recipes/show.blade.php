@extends('layouts.app')

@section('title', $recipe->title.' — recette au Diabliss | VD Pharma')

@section('description', $recipe->excerpt ?: 'Recette au Diabliss proposée par Vert Distribution SARL.U.')

@section('content')
<section class="page-hero">
    <div class="container-x">
        <nav class="breadcrumb" aria-label="Fil d’Ariane">
            <a href="{{ route('home') }}">Accueil</a>
            <span class="breadcrumb__sep" aria-hidden="true">/</span>
            <a href="{{ route('recipes.index') }}">Recettes</a>
            <span class="breadcrumb__sep" aria-hidden="true">/</span>
            <span aria-current="page">{{ $recipe->title }}</span>
        </nav>
        <div class="page-hero__inner">
            <span class="eyebrow">{{ $recipe->duration_label }}</span>
            <h1 class="h1">{{ $recipe->title }}</h1>
            <p class="lead">{{ $recipe->excerpt }}</p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container-x split split--top">
        <div class="prose">
            @foreach (preg_split('/\n{2,}/', trim($recipe->body)) as $paragraph)
                <p>{{ $paragraph }}</p>
            @endforeach

            @include('partials.warning')
        </div>

        <div>
            @if ($recipe->image_url)
                <div class="media-frame media-frame--wide">
                    <img src="{{ $recipe->image_url }}" alt="{{ $recipe->title }}" width="700" height="438">
                </div>
            @endif

            <div class="panel" style="margin-top:1.2rem;">
                <h2 class="h4" style="margin:0 0 .4rem;">Ingrédient principal</h2>
                <p class="small" style="margin:0 0 .9rem;">Une portion de Diabliss (4 g) est utilisée dans cette recette.</p>
                <a class="btn btn--primary btn--sm" href="{{ route('products.show', 'diabliss-500g') }}">Voir le format 500 g</a>
            </div>

            @if ($recipes->isNotEmpty())
                <div style="margin-top:1.4rem;">
                    <h2 class="h4" style="margin:0 0 .6rem;">Autres recettes</h2>
                    <ul class="feature-list">
                        @foreach ($recipes as $other)
                            <li><a href="{{ route('recipes.show', $other) }}">{{ $other->title }}</a></li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    </div>
</section>
@endsection
