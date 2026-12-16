@extends('layouts.app')

@section('title', 'Questions fréquentes sur Diabliss | VD Pharma Abidjan')

@section('description', 'Réponses aux questions les plus fréquentes sur Diabliss : composition, utilisation, glucides, prix, commande et livraison à Abidjan.')

@section('schema')
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => $faqs->map(fn ($faq) => [
        '@type' => 'Question',
        'name' => $faq->question,
        'acceptedAnswer' => ['@type' => 'Answer', 'text' => $faq->answer],
    ])->values()->all(),
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
@endsection

@php
    $categories = [
        'general' => 'Produit et composition',
        'utilisation' => 'Utilisation et glucides',
        'commande' => 'Commande et livraison',
        'produit' => 'Informations complémentaires',
    ];
@endphp

@section('content')
<section class="page-hero">
    <div class="container-x">
        <nav class="breadcrumb" aria-label="Fil d’Ariane">
            <a href="{{ route('home') }}">Accueil</a>
            <span class="breadcrumb__sep" aria-hidden="true">/</span>
            <span aria-current="page">FAQ</span>
        </nav>
        <div class="page-hero__inner">
            <span class="eyebrow">Questions fréquentes</span>
            <h1 class="h1">Tout ce que nous pouvons affirmer, sans exagérer</h1>
            <p class="lead">
                Les réponses ci-dessous s’appuient sur les emballages fournis et sur le fonctionnement
                réel de nos commandes. Si une information manque, nous vous le disons.
            </p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container-x">
        <div class="stack" style="--stack-gap:2.4rem;">
            @foreach ($faqs->groupBy('category') as $category => $items)
                <div>
                    <h2 class="h3" style="margin:0 0 1rem;">{{ $categories[$category] ?? 'Autres questions' }}</h2>
                    @include('partials.faq-list', ['faqs' => $items])
                </div>
            @endforeach
        </div>

        <div style="margin-top:2rem;">
            @include('partials.warning')
        </div>
    </div>
</section>

<section class="section section-ivory">
    <div class="container-x">
        <div class="cta-band">
            <div class="cta-band__copy">
                <h2 class="h2">Votre question n’est pas dans la liste ?</h2>
                <p>Écrivez directement à notre équipe : nous répondons aux questions produit comme aux demandes de commande.</p>
            </div>
            <div class="cta-band__actions">
                <a class="btn btn--whatsapp btn--lg" href="{{ \App\Models\SiteSetting::whatsappLink('Bonjour Vert Distribution, j’ai une question qui n’est pas dans la FAQ.') }}" target="_blank" rel="noopener">WhatsApp</a>
                <a class="btn btn--white btn--lg" href="{{ route('contact') }}">Formulaire de contact</a>
            </div>
        </div>
    </div>
</section>
@endsection
