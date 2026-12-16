@extends('layouts.app')

@section('title', 'Diabliss à Abidjan — sucre de canne aux extraits de plantes | VD Pharma')

@section('description', 'Diabliss, sucre de canne aux extraits de plantes, distribué à Abidjan par Vert Distribution SARL.U. Formats 500 g et 200 g, composition vérifiée, commande par WhatsApp.')

@section('schema')
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'WebSite',
    'name' => $siteName,
    'url' => url('/'),
    'inLanguage' => 'fr-CI',
    'publisher' => [
        '@type' => 'Organization',
        'name' => $companyName,
        'telephone' => $orderPhone,
        'email' => $contactEmail,
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => $companyAddress,
            'addressLocality' => 'Abidjan',
            'addressCountry' => 'CI',
        ],
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
@endsection

@section('content')
<section class="hero">
    <div class="container-x hero__grid">
        <div class="hero__copy">
            <span class="eyebrow">Vert Distribution · Abidjan</span>
            <h1 class="display hero__title">
                Diabliss,<br>
                le sucre de canne<br>
                <em>aux extraits de plantes</em>
            </h1>
            <p class="lead">
                Huit ingrédients, une portion de 4 g, deux formats. Diabliss est distribué à Abidjan
                par Vert Distribution SARL.U, avec une information claire sur ce que contient l’emballage.
            </p>
            <div class="hero__actions">
                <a class="btn btn--primary btn--lg" href="{{ route('products.index') }}">
                    Découvrir les formats
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                </a>
                <a class="btn btn--whatsapp btn--lg" href="{{ \App\Models\SiteSetting::whatsappLink('Bonjour Vert Distribution, je souhaite commander Diabliss. Pouvez-vous me confirmer le prix et la disponibilité ?') }}" target="_blank" rel="noopener">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12.04 2a9.9 9.9 0 0 0-8.5 15L2 22l5.14-1.5A9.9 9.9 0 1 0 12.04 2Zm5.8 14.1c-.25.7-1.4 1.3-2 1.35-.55.05-1.2.1-3.45-.85-2.7-1.15-4.4-3.95-4.55-4.15-.15-.2-1.1-1.5-1.1-2.85s.7-2 .95-2.3c.25-.3.55-.35.75-.35h.55c.15 0 .4-.05.6.45.25.6.85 2.05.9 2.2.05.15.1.3 0 .5-.1.2-.15.3-.3.5-.15.2-.3.4-.45.55-.15.15-.3.3-.15.6.15.3.7 1.15 1.5 1.85 1.05.9 1.9 1.2 2.2 1.35.3.15.45.1.6-.05.15-.15.7-.8.9-1.1.2-.3.4-.25.65-.15.25.1 1.7.8 2 .95.3.15.5.2.55.3.05.1.05.6-.2 1.3Z"/></svg>
                    Commander sur WhatsApp
                </a>
            </div>
            <div class="hero__trust">
                <span>
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m5 12 5 5L20 6"/></svg>
                    8 ingrédients listés sur l’emballage
                </span>
                <span>
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m5 12 5 5L20 6"/></svg>
                    Formats 500 g et 200 g
                </span>
                <span>
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m5 12 5 5L20 6"/></svg>
                    Livraison à Abidjan
                </span>
            </div>
        </div>

        <div class="hero__visual">
            <div class="hero__stage">
                <img
                    src="{{ asset('images/products/diabliss-lifestyle-ingredients-800.webp') }}"
                    alt="Diabliss entouré de grenade, curcuma, gingembre et épices"
                    width="800"
                    height="800"
                    fetchpriority="high"
                >
                <span class="hero__gold-line" aria-hidden="true"></span>
                <div class="hero__caption">
                    <strong>Diabliss 500 g</strong>
                    <span>Sachet refermable · environ 125 portions</span>
                </div>
            </div>
            <div class="hero__pack">
                <img
                    src="{{ asset('images/products/diabliss-500g-front-480.webp') }}"
                    alt="Sachet Diabliss 500 g"
                    width="480"
                    height="668"
                    loading="lazy"
                >
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container-x">
        <div class="section-head">
            <span class="eyebrow">Les formats</span>
            <h2 class="h2">Deux présentations, une même composition</h2>
            <p class="lead">
                Le sachet de 500 g pour la maison, la boîte de 40 sachets de 5 g pour les déplacements.
                Le prix est confirmé par un conseiller avant chaque commande.
            </p>
        </div>

        <div class="product-grid">
            @foreach ($products as $index => $product)
                @include('partials.product-card', ['product' => $product, 'index' => $index + 1])
            @endforeach
        </div>

        <p class="source-note">
            Ingrédients et valeurs nutritionnelles relevés sur l’emballage du format 500 g fourni par la société.
            Le format 200 g est en cours de vérification pour sa face arrière.
        </p>
    </div>
</section>

@php
    $flowMedia = config('vdpharma_media');
    $flowVideos = collect($flowMedia['products'])->pluck('video')->filter()->values();
    $featureVideo = $flowMedia['home']['feature_video'];
@endphp

<section class="section section-navy" aria-labelledby="titre-en-mouvement">
    <div class="container-x">
        <div class="section-head">
            <span class="eyebrow">Diabliss en mouvement</span>
            <h2 class="h2" id="titre-en-mouvement">Découvrez les deux formats en volume</h2>
            <p class="lead">
                Deux aperçus 3D pour visualiser le sachet refermable de 500 g et la boîte de 200 g sous un autre
                angle. Cliquez sur une vidéo pour la lancer.
            </p>
        </div>

        <div class="flow-products">
            @foreach ($flowVideos as $video)
                <x-flow-video
                    :slug="$video['slug']"
                    :ratio="$video['ratio']"
                    :label="$video['label']"
                />
            @endforeach
        </div>
    </div>
</section>

<section class="section" aria-labelledby="titre-au-quotidien">
    <div class="container-x">
        <div class="section-head">
            <span class="eyebrow">Diabliss au quotidien</span>
            <h2 class="h2" id="titre-au-quotidien">Des moments simples, à tout âge</h2>
            <p class="lead">
                Du petit-déjeuner en famille au thé partagé sur la véranda, en passant par la pause café au bureau :
                des scènes du quotidien pour montrer comment Diabliss accompagne les rituels du matin, avec une
                portion repère de 4 g ou un sachet de 5 g.
            </p>
        </div>

        <div class="flow-split">
            <x-flow-video
                :slug="$featureVideo['slug']"
                :ratio="$featureVideo['ratio']"
                :label="$featureVideo['label']"
                :autoplay="true"
            />
            <div>
                <span class="eyebrow">À tout âge</span>
                <h3 class="h2" style="margin:.9rem 0 1rem;">{{ $featureVideo['title'] }}</h3>
                <p class="body-copy" style="margin:0 0 1.2rem;">{{ $featureVideo['text'] }}</p>
                <p class="small" style="margin:0;">
                    Le sachet de 500 g contient environ 125 portions de 4 g ; la boîte de 200 g contient
                    40 sachets individuels de 5 g.
                </p>
            </div>
        </div>

        <div class="flow-portraits">
            @foreach ($flowMedia['home']['portrait_videos'] as $moment)
                <article class="flow-moment">
                    <x-flow-video
                        :slug="$moment['slug']"
                        :ratio="$moment['ratio']"
                        :label="$moment['label']"
                    />
                    <h3 class="flow-moment__title">{{ $moment['title'] }}</h3>
                    <p class="flow-moment__text">{{ $moment['text'] }}</p>
                </article>
            @endforeach
        </div>

        <div class="flow-gallery-wide">
            @foreach ($flowMedia['home']['stills_wide'] as $still)
                <x-flow-image
                    :name="$still['image']"
                    :alt="$still['alt']"
                    :ratio="$still['ratio']"
                    sizes="(max-width: 720px) 100vw, 50vw"
                />
            @endforeach
        </div>

        <div class="flow-gallery-portrait">
            @foreach ($flowMedia['home']['stills_portrait'] as $still)
                <x-flow-image
                    :name="$still['image']"
                    :alt="$still['alt']"
                    :ratio="$still['ratio']"
                    sizes="(max-width: 720px) 50vw, 33vw"
                />
            @endforeach
        </div>

        <div style="margin-top:1.6rem;">
            @include('partials.warning')
        </div>
    </div>
</section>

<section class="section section-ivory">
    <div class="container-x split">
        <div class="media-frame media-frame--tall">
            <img
                src="{{ asset('images/products/diabliss-lifestyle-ingredients-800.webp') }}"
                alt="Grenade, curcuma, gingembre, fenugrec, cannelle et poivre noir"
                width="800"
                height="800"
                loading="lazy"
            >
            <span class="media-frame__badge">Ingrédients</span>
        </div>
        <div>
            <span class="eyebrow">Composition</span>
            <h2 class="h2" style="margin:.9rem 0 1rem;">Ce que contient réellement l’emballage</h2>
            <p class="body-copy" style="margin:0 0 1.4rem;">
                La liste d’ingrédients figure dans cet ordre sur le sachet : sucre de canne, fenugrec,
                cannelle, poivre noir, amla, curcuma, grenade et gingembre. Aucun additif n’est mentionné
                sur l’étiquette fournie.
            </p>
            <ul class="feature-list">
                <li><strong>Sucre de canne</strong> — base de la préparation.</li>
                <li><strong>Extraits de plantes</strong> — sept plantes listées après le sucre.</li>
                <li><strong>Portion de 4 g</strong> — environ une cuillère à café pour le format 500 g.</li>
                <li><strong>Fabriqué en Inde</strong> — mention présente sur l’emballage.</li>
            </ul>
            <div style="margin-top:1.6rem;">
                <a class="link-arrow" href="{{ route('composition') }}">
                    Voir la composition détaillée
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                </a>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container-x">
        <div class="section-head section-head--center">
            <span class="eyebrow">Utilisation</span>
            <h2 class="h2">Simple à intégrer, clair à comprendre</h2>
            <p class="lead" style="margin-inline:auto;">
                Diabliss s’utilise comme un produit alimentaire, dans le cadre d’une alimentation variée.
                Voici comment le préparer sans se tromper sur les quantités.
            </p>
        </div>

        <div class="usecase-grid">
            <article class="usecase">
                <span class="usecase__n">01</span>
                <h3>Mesurer la portion</h3>
                <p>Une portion correspond à 4 g, soit environ une cuillère à café pour le sachet de 500 g. La boîte de 200 g contient des sachets de 5 g déjà dosés.</p>
            </article>
            <article class="usecase">
                <span class="usecase__n">02</span>
                <h3>Ajouter à une boisson ou un plat</h3>
                <p>Infusion, yaourt, bouillie : Diabliss se dissout ou se mélange facilement. Retrouvez trois recettes simples dans notre rubrique recettes.</p>
            </article>
            <article class="usecase">
                <span class="usecase__n">03</span>
                <h3>Compter les glucides</h3>
                <p>Une portion de 4 g apporte 4 g de glucides, dont 4 g de sucres. Si vous surveillez votre apport, intégrez cette valeur à votre alimentation.</p>
            </article>
        </div>

        <div style="margin-top:1.6rem;">
            @include('partials.warning')
        </div>
    </div>
</section>

<section class="section section-pale">
    <div class="container-x">
        <div class="section-head">
            <span class="eyebrow">Qualité de l’information</span>
            <h2 class="h2">Ce que nous publions, et ce que nous ne publions pas</h2>
        </div>

        <div class="trust-band">
            <div class="trust-item">
                <span class="trust-item__icon">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M9 12h6M9 16h4"/><path d="M7 3h7l5 5v11a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Z"/></svg>
                </span>
                <div>
                    <h3>Données issues de l’emballage</h3>
                    <p>Composition, poids et valeurs nutritionnelles du format 500 g proviennent de la face arrière du sachet fourni.</p>
                </div>
            </div>
            <div class="trust-item">
                <span class="trust-item__icon">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 3v18M5 8l7-5 7 5"/><path d="M5 8v8l7 5 7-5V8"/></svg>
                </span>
                <div>
                    <h3>Aucune allégation santé</h3>
                    <p>Pas de promesse de guérison, de remplacement d’un traitement ni d’allégation sur le sucre. Diabliss contient du sucre, nous l’écrivons.</p>
                </div>
            </div>
            <div class="trust-item">
                <span class="trust-item__icon">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 21s7-6.4 7-11a7 7 0 1 0-14 0c0 4.6 7 11 7 11Z"/><circle cx="12" cy="10" r="2.5"/></svg>
                </span>
                <div>
                    <h3>Distribution locale</h3>
                    <p>Les commandes sont traitées à Abidjan par Vert Distribution SARL.U, à Cocody Riviera Attoban.</p>
                </div>
            </div>
        </div>
    </div>
</section>

@if ($recipe)
<section class="section">
    <div class="container-x split split--reverse">
        <div class="split__media media-frame media-frame--wide">
            @if ($recipe->image_url)
                <img src="{{ $recipe->image_url }}" alt="{{ $recipe->title }}" width="700" height="438" loading="lazy">
            @endif
            <span class="media-frame__badge">{{ $recipe->duration_label }}</span>
        </div>
        <div>
            <span class="eyebrow">Recette</span>
            <h2 class="h2" style="margin:.9rem 0 1rem;">{{ $recipe->title }}</h2>
            <p class="body-copy" style="margin:0 0 1.4rem;">{{ $recipe->excerpt }}</p>
            <a class="btn btn--outline" href="{{ route('recipes.show', $recipe) }}">Lire la recette</a>
        </div>
    </div>
</section>
@endif

<section class="section section-ivory">
    <div class="container-x">
        <div class="split split--top">
            <div>
                <span class="eyebrow">Questions fréquentes</span>
                <h2 class="h2" style="margin:.9rem 0 1rem;">Vos questions, nos réponses</h2>
                <p class="body-copy">
                    Prix, utilisation, glucides, livraison : les réponses sont rédigées à partir des
                    informations vérifiées et du fonctionnement réel de nos commandes.
                </p>
                <div style="margin-top:1.4rem;">
                    <a class="link-arrow" href="{{ route('faq') }}">
                        Toutes les questions
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                    </a>
                </div>
            </div>
            @include('partials.faq-list', ['faqs' => $faqs])
        </div>
    </div>
</section>

<section class="section">
    <div class="container-x">
        <div class="cta-band">
            <div class="cta-band__copy">
                <h2 class="h2">Une question avant de commander ?</h2>
                <p>
                    Écrivez-nous sur WhatsApp : un conseiller confirme la disponibilité, le prix
                    et les modalités de livraison. Lorsque le prix est confirmé, le paiement en ligne
                    via SasPay est aussi proposé sur la fiche produit.
                </p>
            </div>
            <div class="cta-band__actions">
                <a class="btn btn--whatsapp btn--lg" href="{{ \App\Models\SiteSetting::whatsappLink('Bonjour Vert Distribution, je souhaite commander Diabliss. Pouvez-vous me confirmer le prix et la disponibilité ?') }}" target="_blank" rel="noopener">
                    Commander sur WhatsApp
                </a>
                <a class="btn btn--ghost-light btn--lg" href="{{ route('contact') }}">Nous écrire</a>
            </div>
        </div>
    </div>
</section>
@endsection
