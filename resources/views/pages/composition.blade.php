@extends('layouts.app')

@section('title', 'Composition de Diabliss — sucre de canne et extraits de plantes | VD Pharma')

@section('description', 'La composition de Diabliss, ingrédient par ingrédient : sucre de canne, fenugrec, cannelle, poivre noir, amla, curcuma, grenade et gingembre. Données issues de l’emballage.')

@section('content')
<section class="page-hero">
    <div class="container-x">
        <nav class="breadcrumb" aria-label="Fil d’Ariane">
            <a href="{{ route('home') }}">Accueil</a>
            <span class="breadcrumb__sep" aria-hidden="true">/</span>
            <span aria-current="page">Composition</span>
        </nav>
        <div class="page-hero__inner">
            <span class="eyebrow">Transparence</span>
            <h1 class="h1">Huit ingrédients, dans l’ordre de l’étiquette</h1>
            <p class="lead">
                La composition publiée ici reprend mot pour mot la liste d’ingrédients du sachet
                de 500 g fourni par la société. Aucun ingrédient n’a été ajouté ni omis.
            </p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container-x split">
        <div class="media-frame media-frame--tall">
            <img
                src="{{ asset('images/products/diabliss-lifestyle-ingredients-800.webp') }}"
                alt="Ingrédients de Diabliss : grenade, curcuma, gingembre, fenugrec, cannelle et poivre noir"
                width="800"
                height="800"
            >
            <span class="media-frame__badge">Photo non contractuelle</span>
        </div>
        <div>
            <span class="eyebrow">La liste complète</span>
            <h2 class="h2" style="margin:.9rem 0 1rem;">Sucre de canne, puis sept plantes</h2>
            <p class="body-copy" style="margin-bottom:1.2rem;">
                L’ordre d’une liste d’ingrédients suit leur proportion décroissante. Le sucre de canne
                est donc l’ingrédient principal, suivi du fenugrec, de la cannelle, du poivre noir,
                de l’amla, du curcuma, de la grenade et du gingembre.
            </p>
            <ul class="feature-list">
                <li><strong>Le sucre est assumé</strong> — Diabliss contient du sucre de canne, et l’étiquette l’indique clairement.</li>
                <li><strong>Pas d’allégation thérapeutique</strong> — aucune promesse de guérison ni de remplacement d’un traitement.</li>
                <li><strong>Pas de valeurs inventées</strong> — les données absentes sont signalées comme telles.</li>
            </ul>
            <div style="margin-top:1.5rem;">
                @include('partials.warning')
            </div>
        </div>
    </div>
</section>

<section class="section section-ivory">
    <div class="container-x">
        <div class="section-head">
            <span class="eyebrow">Ingrédients</span>
            <h2 class="h2">Chaque plante, à sa place</h2>
            <p class="lead">
                Les descriptions ci-dessous sont générales : elles présentent les plantes telles qu’elles
                sont connues, sans leur attribuer d’effet sur la santé.
            </p>
        </div>

        <div class="ingredient-grid">
            @foreach ($ingredients as $ingredient)
                <article class="ingredient-card">
                    @if ($ingredient->url)
                        <div class="ingredient-photo">
                            <img src="{{ $ingredient->url }}" alt="{{ $ingredient->name }}" width="700" height="700" loading="lazy">
                            <span class="ingredient-photo__label">{{ $ingredient->name }}</span>
                        </div>
                    @else
                        <span class="ingredient-card__icon" aria-hidden="true">{{ mb_strtoupper(mb_substr($ingredient->name, 0, 2)) }}</span>
                    @endif
                    @if ($ingredient->url)
                        <h3 class="sr-only">{{ $ingredient->name }}</h3>
                    @else
                        <h3>{{ $ingredient->name }}</h3>
                    @endif
                    <p>{{ $ingredient->description }}</p>
                </article>
            @endforeach
        </div>

        <p class="source-note">
            Les visuels d’ingrédients sont des recadrages de la photo fournie avec le kit produit.
            L’amla et le sucre de canne n’ont pas de visuel dédié : aucun visuel n’a été inventé.
        </p>
    </div>
</section>

<section class="section">
    <div class="container-x">
        <div class="section-head">
            <span class="eyebrow">Nutrition</span>
            <h2 class="h2">Valeurs nutritionnelles vérifiées</h2>
            <p class="lead">
                Seul le format 500 g dispose d’une face arrière exploitable. Les valeurs du format
                200 g ne sont pas extrapolées.
            </p>
        </div>

        <div class="stack" style="--stack-gap:2rem;">
            @foreach ($products as $product)
                <div>
                    <h3 class="h3" style="margin:0 0 .8rem;">{{ $product->name }}</h3>
                    @if ($product->nutritionFacts->isNotEmpty())
                        <div class="table-wrap" tabindex="0" role="region" aria-label="Valeurs nutritionnelles de {{ $product->name }}">
                            <table class="data-table">
                                <caption class="sr-only">Valeurs nutritionnelles de {{ $product->name }}</caption>
                                <thead>
                                    <tr>
                                        <th scope="col">Repère</th>
                                        <th scope="col">Pour 100 g</th>
                                        <th scope="col">Par portion de 4 g</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($product->nutritionFacts as $fact)
                                        <tr>
                                            <th scope="row">{{ $fact->label }}</th>
                                            <td>{{ $fact->value_per_100 }}</td>
                                            <td>{{ $fact->value_per_portion }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @if ($product->nutrition_source_note)
                            <p class="source-note">{{ $product->nutrition_source_note }}</p>
                        @endif
                    @else
                        <div class="alert alert--warning" role="note">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 9v4M12 17v.01"/><path d="M10.3 3.9 2.5 17.4A1.6 1.6 0 0 0 3.9 20h16.2a1.6 1.6 0 0 0 1.4-2.6L13.7 3.9a1.9 1.9 0 0 0-3.4 0Z"/></svg>
                            <span>Tableau nutritionnel en attente : la face arrière de la boîte de 200 g n’a pas été fournie. Aucune valeur n’est affichée pour ce format.</span>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
