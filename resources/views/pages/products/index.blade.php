@extends('layouts.app')

@section('title', 'Produits Diabliss — formats 500 g et 200 g | VD Pharma Abidjan')

@section('description', 'Comparez les deux formats Diabliss distribués à Abidjan : sachet refermable de 500 g et boîte de 40 sachets de 5 g. Composition, nutrition et paiement en ligne sécurisé via SasPay.')

@section('schema')
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'ItemList',
    'name' => 'Produits Diabliss',
    'itemListElement' => $products->values()->map(fn ($product, $index) => [
        '@type' => 'ListItem',
        'position' => $index + 1,
        'url' => route('products.show', $product),
        'name' => $product->name,
    ])->all(),
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
@endsection

@section('content')
<section class="page-hero">
    <div class="container-x">
        <nav class="breadcrumb" aria-label="Fil d’Ariane">
            <a href="{{ route('home') }}">Accueil</a>
            <span class="breadcrumb__sep" aria-hidden="true">/</span>
            <span aria-current="page">Produits</span>
        </nav>
        <div class="page-hero__inner">
            <span class="eyebrow">Catalogue</span>
            <h1 class="h1">Diabliss, deux formats pour deux usages</h1>
            <p class="lead">
                Le sachet de 500 g pour la maison, la boîte de 200 g pour les déplacements.
                Les deux formats partagent la même liste d’ingrédients.
            </p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container-x">
        <div class="product-grid">
            @foreach ($products as $index => $product)
                @include('partials.product-card', ['product' => $product, 'index' => $index + 1])
            @endforeach
        </div>

        <div class="notice notice--blue" style="margin-top:2rem;" role="note">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8v5M12 16.5v.01"/></svg>
            <span>
                Le prix n’est pas affiché tant qu’il n’a pas été confirmé par la société.
                Chaque demande est validée par un conseiller avant la livraison.
            </span>
        </div>
    </div>
</section>

<section class="section section-ivory">
    <div class="container-x">
        <div class="section-head">
            <span class="eyebrow">Comparatif</span>
            <h2 class="h2">Choisir selon votre usage</h2>
        </div>

        <div class="table-wrap" tabindex="0" role="region" aria-label="Comparaison des formats Diabliss 500 g et 200 g">
            <table class="data-table">
                <caption class="sr-only">Comparaison des formats Diabliss 500 g et 200 g</caption>
                <thead>
                    <tr>
                        <th scope="col">Critère</th>
                        @foreach ($products as $product)
                            <th scope="col">{{ $product->name }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <th scope="row">Poids net</th>
                        @foreach ($products as $product)
                            <td>{{ $product->net_weight_label }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <th scope="row">Conditionnement</th>
                        @foreach ($products as $product)
                            <td>{{ $product->format_label }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <th scope="row">Portions</th>
                        @foreach ($products as $product)
                            <td>{{ $product->presentation_label ?? 'Environ 125 portions de 4 g' }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <th scope="row">Glucides par portion</th>
                        @foreach ($products as $product)
                            <td>{{ $product->slug === 'diabliss-500g' ? '4 g' : 'À confirmer' }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <th scope="row">Prix</th>
                        @foreach ($products as $product)
                            <td>{{ $product->price_is_pending ? 'À confirmer' : $product->display_price }}</td>
                        @endforeach
                    </tr>
                </tbody>
            </table>
        </div>

        <div style="margin-top:1.6rem;">
            @include('partials.warning')
        </div>
    </div>
</section>
@endsection
