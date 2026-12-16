@extends('layouts.app')

@section('title', 'À propos de Vert Distribution SARL.U — distributeur Diabliss | VD Pharma')

@section('description', 'Vert Distribution SARL.U, société de distribution à Cocody Riviera Attoban, Abidjan, distribue Diabliss en Côte d’Ivoire.')

@section('content')
<section class="page-hero">
    <div class="container-x">
        <nav class="breadcrumb" aria-label="Fil d’Ariane">
            <a href="{{ route('home') }}">Accueil</a>
            <span class="breadcrumb__sep" aria-hidden="true">/</span>
            <span aria-current="page">À propos</span>
        </nav>
        <div class="page-hero__inner">
            <span class="eyebrow">La société</span>
            <h1 class="h1">{{ $page?->title ?? 'À propos de Vert Distribution' }}</h1>
            <p class="lead">{{ $page?->subtitle ?? 'Distributeur de Diabliss à Abidjan' }}</p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container-x split split--top">
        <div class="prose">
            @if ($page && filled($page->body))
                {!! $page->body !!}
            @else
                <p>Vert Distribution SARL.U est une société de distribution basée à Cocody Riviera Attoban, à Abidjan. Nous distribuons Diabliss en Côte d’Ivoire et accompagnons les personnes qui souhaitent découvrir ce produit alimentaire.</p>
                <p>Chaque demande est traitée par un conseiller, par WhatsApp ou par téléphone, afin de confirmer la disponibilité, le prix et les modalités de livraison.</p>
            @endif
        </div>

        <div>
            <div class="panel">
                <h2 class="h3" style="margin:0 0 1rem;">Informations pratiques</h2>
                <div class="contact-line">
                    <span class="contact-line__icon">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 21s7-6.4 7-11a7 7 0 1 0-14 0c0 4.6 7 11 7 11Z"/><circle cx="12" cy="10" r="2.5"/></svg>
                    </span>
                    <div>
                        <strong>Adresse</strong><br>
                        {{ $companyAddress }}
                    </div>
                </div>
                <div class="contact-line">
                    <span class="contact-line__icon">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M6.5 3h3l1.5 4-2 1.5a12 12 0 0 0 5.5 5.5L16 12l4 1.5v3a2 2 0 0 1-2.2 2A16 16 0 0 1 4.5 5.2 2 2 0 0 1 6.5 3Z"/></svg>
                    </span>
                    <div>
                        <strong>Commandes</strong><br>
                        <a href="{{ \App\Models\SiteSetting::phoneLink($orderPhone) }}">{{ $orderPhone }}</a>
                    </div>
                </div>
                <div class="contact-line">
                    <span class="contact-line__icon">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m4 7 8 6 8-6"/></svg>
                    </span>
                    <div>
                        <strong>E-mail</strong><br>
                        <a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a>
                    </div>
                </div>
                <div class="contact-line">
                    <span class="contact-line__icon">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                    </span>
                    <div>
                        <strong>Horaires</strong><br>
                        {{ $openingHours }}
                    </div>
                </div>
            </div>

            <div style="margin-top:1.2rem;">
                @include('partials.warning')
            </div>
        </div>
    </div>
</section>

<section class="section section-ivory">
    <div class="container-x">
        <div class="section-head">
            <span class="eyebrow">Notre approche</span>
            <h2 class="h2">Distribuer, expliquer, ne rien promettre d’excessif</h2>
        </div>
        <div class="usecase-grid">
            <article class="usecase">
                <h3>Information vérifiée</h3>
                <p>Nous publions les mentions des emballages fournis et signalons clairement les informations manquantes.</p>
            </article>
            <article class="usecase">
                <h3>Commande accompagnée</h3>
                <p>Aucune commande n’est confirmée automatiquement : un conseiller valide le prix et la livraison avec vous.</p>
            </article>
            <article class="usecase">
                <h3>Ancrage local</h3>
                <p>Notre activité de distribution s’organise depuis Abidjan, à Cocody Riviera Attoban.</p>
            </article>
        </div>
    </div>
</section>
@endsection
