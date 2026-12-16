@extends('layouts.app')

@section('title', 'Comment utiliser Diabliss — portions et glucides | VD Pharma')

@section('description', 'Mode d’emploi de Diabliss : une portion de 4 g pour le sachet de 500 g, un sachet de 5 g pour la boîte de 200 g. Glucides par portion et conseils d’usage.')

@section('content')
<section class="page-hero">
    <div class="container-x">
        <nav class="breadcrumb" aria-label="Fil d’Ariane">
            <a href="{{ route('home') }}">Accueil</a>
            <span class="breadcrumb__sep" aria-hidden="true">/</span>
            <span aria-current="page">Utilisation</span>
        </nav>
        <div class="page-hero__inner">
            <span class="eyebrow">Mode d’emploi</span>
            <h1 class="h1">Une portion, une cuillère, un sachet</h1>
            <p class="lead">
                Diabliss s’utilise comme un produit alimentaire. Voici les quantités indiquées
                sur les emballages et les points à garder en tête, notamment si vous suivez
                votre apport en glucides.
            </p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container-x">
        <div class="usecase-grid">
            <article class="usecase">
                <span class="usecase__n">01</span>
                <h3>Sachet de 500 g</h3>
                <p>Une portion correspond à 4 g, soit environ une cuillère à café. Le sachet indique environ 125 portions.</p>
            </article>
            <article class="usecase">
                <span class="usecase__n">02</span>
                <h3>Boîte de 200 g</h3>
                <p>La boîte contient 40 sachets individuels de 5 g. Chaque sachet correspond à une portion déjà dosée.</p>
            </article>
            <article class="usecase">
                <span class="usecase__n">03</span>
                <h3>Dans une boisson ou un plat</h3>
                <p>Infusion, yaourt, bouillie : ajoutez la portion et mélangez. Trois recettes détaillées sont disponibles.</p>
            </article>
        </div>
    </div>
</section>

<section class="section section-ivory">
    <div class="container-x split split--top">
        <div>
            <span class="eyebrow">Repères</span>
            <h2 class="h2" style="margin:.9rem 0 1rem;">Ce qu’apporte une portion</h2>
            <p class="body-copy" style="margin-bottom:1.2rem;">
                D’après l’étiquette du format 500 g, une portion de 4 g apporte 63 kJ / 15 kcal
                et 4 g de glucides, dont 4 g de sucres. Ces valeurs sont issues de la face arrière
                du sachet fourni.
            </p>

            <div class="table-wrap" tabindex="0" role="region" aria-label="Apport d’une portion de 4 g">
                <table class="data-table">
                    <caption class="sr-only">Apport d’une portion de 4 g</caption>
                    <thead>
                        <tr>
                            <th scope="col">Repère</th>
                            <th scope="col">Pour 4 g</th>
                            <th scope="col">Pour 100 g</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr><th scope="row">Énergie</th><td>63 kJ / 15 kcal</td><td>1570 kJ / 375 kcal</td></tr>
                        <tr><th scope="row">Glucides</th><td>4 g</td><td>100 g</td></tr>
                        <tr><th scope="row">dont sucres</th><td>4 g</td><td>100 g</td></tr>
                        <tr><th scope="row">Matières grasses</th><td>0 g</td><td>0 g</td></tr>
                        <tr><th scope="row">Protéines</th><td>0 g</td><td>0 g</td></tr>
                        <tr><th scope="row">Sel</th><td>0 g</td><td>0 g</td></tr>
                    </tbody>
                </table>
            </div>
            <p class="source-note">Source : face arrière du sachet Diabliss 500 g. Le format 200 g n’a pas encore de tableau validé.</p>
        </div>

        <div>
            <div class="panel panel--ivory">
                <h2 class="h3" style="margin:0 0 .7rem;">Si vous vivez avec un diabète</h2>
                <p class="body-copy" style="margin:0 0 1rem;">
                    Diabliss contient du sucre : une portion de 4 g apporte 4 g de glucides.
                    Ce produit alimentaire ne remplace pas l’insuline ni aucun traitement.
                </p>
                <ul class="feature-list">
                    <li>Prenez en compte les glucides consommés dans votre suivi habituel.</li>
                    <li>Demandez conseil à votre professionnel de santé avant de l’intégrer.</li>
                    <li>Ne modifiez jamais un traitement sans avis médical.</li>
                </ul>
            </div>

            <div style="margin-top:1.2rem;">
                @include('partials.warning')
            </div>
        </div>
    </div>
</section>

@if ($faqs->isNotEmpty())
    <section class="section">
        <div class="container-x">
            <div class="section-head">
                <span class="eyebrow">Questions d’usage</span>
                <h2 class="h2">Ce qu’il faut retenir</h2>
            </div>
            @include('partials.faq-list', ['faqs' => $faqs])
        </div>
    </section>
@endif

<section class="section section-ivory">
    <div class="container-x">
        <div class="cta-band">
            <div class="cta-band__copy">
                <h2 class="h2">Besoin d’un conseil sur le format à choisir ?</h2>
                <p>Écrivez-nous : nous répondons aux questions sur les quantités, les formats et la livraison.</p>
            </div>
            <div class="cta-band__actions">
                <a class="btn btn--whatsapp btn--lg" href="{{ \App\Models\SiteSetting::whatsappLink('Bonjour Vert Distribution, j’ai une question sur l’utilisation de Diabliss.') }}" target="_blank" rel="noopener">Écrire sur WhatsApp</a>
                <a class="btn btn--white btn--lg" href="{{ route('recipes.index') }}">Voir les recettes</a>
            </div>
        </div>
    </div>
</section>
@endsection
