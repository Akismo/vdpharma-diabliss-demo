@extends('layouts.app')

@php
    $mainImage = $product->primaryImage?->url ?? $product->images->first()?->url;
    $gallery = $product->images;
@endphp

@section('title', $product->meta_title ?: $product->name.' — Diabliss | VD Pharma Abidjan')

@section('description', $product->meta_description ?: $product->short_description)

@section('schema')
{!! json_encode(array_filter([
    '@context' => 'https://schema.org',
    '@type' => 'Product',
    'name' => $product->name,
    'description' => strip_tags($product->short_description),
    'image' => $mainImage ? asset(ltrim($mainImage, '/')) : null,
    'brand' => ['@type' => 'Brand', 'name' => 'Diabliss'],
    'weight' => ['@type' => 'QuantitativeValue', 'value' => $product->net_weight_grams, 'unitCode' => 'GRM'],
    'offers' => $product->price_is_pending ? null : [
        '@type' => 'Offer',
        'price' => $product->price_amount,
        'priceCurrency' => $product->currency,
        'availability' => $product->availability_status === 'available'
            ? 'https://schema.org/InStock'
            : 'https://schema.org/PreOrder',
        'url' => route('products.show', $product),
    ],
]), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
@endsection

@section('content')
<section class="page-hero" style="padding-block:1.6rem;">
    <div class="container-x">
        <nav class="breadcrumb" aria-label="Fil d’Ariane">
            <a href="{{ route('home') }}">Accueil</a>
            <span class="breadcrumb__sep" aria-hidden="true">/</span>
            <a href="{{ route('products.index') }}">Produits</a>
            <span class="breadcrumb__sep" aria-hidden="true">/</span>
            <span aria-current="page">{{ $product->name }}</span>
        </nav>
    </div>
</section>

<section class="section" style="padding-top:clamp(1.5rem,3vw,2.5rem);">
    <div class="container-x product-detail">
        <div>
            <div class="gallery" data-gallery>
                <div class="gallery__main" data-gallery-frame>
                    @if ($mainImage)
                        <img
                            id="gallery-main-image"
                            data-gallery-main
                            src="{{ $mainImage }}"
                            alt="{{ $product->primaryImage?->alt_text ?? $product->name }}"
                            width="800"
                            height="800"
                        >
                    @else
                        <p class="gallery__fallback">Photo produit en cours de préparation.</p>
                    @endif
                    @if ($mainImage)
                        <button class="gallery__zoom" type="button" data-gallery-zoom aria-pressed="false" aria-label="Agrandir la photo">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5M11 8v6M8 11h6"/></svg>
                        </button>
                    @endif
                </div>

                @if ($gallery->count() > 1)
                    <div class="gallery__thumbs">
                        @foreach ($gallery as $image)
                            <button
                                class="gallery__thumb"
                                type="button"
                                data-gallery-thumb
                                aria-pressed="{{ $loop->first ? 'true' : 'false' }}"
                                aria-label="Afficher : {{ $image->alt_text }}"
                            >
                                <img src="{{ $image->url }}" alt="{{ $image->alt_text }}" data-full="{{ $image->url }}" width="120" height="120" loading="lazy">
                            </button>
                        @endforeach
                    </div>
                @endif

                @if ($gallery->count() <= 1)
                    <p class="source-note">
                        Une seule photo vérifiée est disponible pour ce format. Les autres faces de l’emballage
                        ne sont pas publiées tant qu’elles n’ont pas été fournies.
                    </p>
                @endif
            </div>

            @if ($product->has_validated_model)
                <div style="margin-top:1.2rem;">
                    <x-product-viewer
                        :model-url="$product->model_url"
                        :poster-url="$product->poster_url ?? $mainImage"
                        :alt="$product->name"
                    />
                </div>
            @endif
        </div>

        <div class="product-info">
            <span class="eyebrow">{{ $product->format_label }} · {{ $product->net_weight_label }}</span>
            <h1 class="h1 product-info__title">{{ $product->name }}</h1>
            <p class="lead" style="margin-top:0;">{{ $product->short_description }}</p>

            <dl class="spec-grid">
                <div class="spec">
                    <dt>Poids net</dt>
                    <dd>{{ $product->net_weight_label }}</dd>
                </div>
                <div class="spec">
                    <dt>Format</dt>
                    <dd>{{ $product->format_label }}</dd>
                </div>
                <div class="spec">
                    <dt>Portion</dt>
                    <dd>{{ $product->unit_weight_grams ? $product->unit_weight_grams.' g' : '4 g (≈ 1 c. à café)' }}</dd>
                </div>
                <div class="spec">
                    <dt>Origine</dt>
                    <dd>{{ $product->origin ?: 'À confirmer' }}</dd>
                </div>
            </dl>

            <div class="buy-box" data-wa-root>
                <div style="display:flex;justify-content:space-between;align-items:center;gap:1rem;flex-wrap:wrap;">
                    @if ($product->price_is_pending)
                        <span class="price__pending">Prix à confirmer</span>
                    @else
                        <p class="price" style="margin:0;">
                            <span class="price__amount">{{ $product->display_price }}</span>
                        </p>
                    @endif
                    <span class="chip chip--{{ $product->availability_tone }}">{{ $product->availability_label }}</span>
                </div>

                <p class="small" style="margin:0;">
                    @if ($onlinePaymentAvailable)
                        Vous pouvez régler votre commande en ligne via SasPay, ou envoyer une simple demande
                        sans paiement. Un conseiller vous contacte ensuite pour confirmer la livraison avant
                        toute expédition.
                    @else
                        La commande est une demande : un conseiller confirme le prix, la disponibilité
                        et la livraison avant toute expédition.
                    @endif
                </p>

                @if ($onlinePaymentAvailable)
                    <div class="pay-online">
                        <div class="pay-online__head">
                            <span class="pay-online__icon" aria-hidden="true">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="10" rx="2"/><path d="M7 11V8a5 5 0 0 1 10 0v3"/></svg>
                            </span>
                            <div>
                                <p class="pay-online__title">Paiement en ligne avec SasPay</p>
                                <p class="pay-online__text">
                                    Mobile Money ou carte bancaire, selon les moyens proposés sur la page de paiement.
                                    Vous serez redirigé(e) vers la page sécurisée SasPay : aucune donnée bancaire n’est
                                    saisie sur ce site.
                                </p>
                            </div>
                        </div>
                        <p class="pay-online__total">
                            Total à payer : <strong data-pay-total>{{ number_format($onlinePaymentTotal, 0, ',', ' ') }} {{ $product->currency }}</strong>
                        </p>
                    </div>
                @endif

                <form method="POST" action="{{ route('orders.store') }}" class="stack" style="--stack-gap:.8rem;">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">

                    @error('payment_method')
                        <div class="form-alert form-alert--error" role="alert">{{ $message }}</div>
                    @enderror

                    <div class="form-grid">
                        <div class="form-field">
                            <label class="form-label" for="customer_name">Nom <span class="req" aria-hidden="true">*</span></label>
                            <input class="form-input" id="customer_name" name="customer_name" type="text" autocomplete="name" required value="{{ old('customer_name') }}">
                            @error('customer_name') <span class="form-error">{{ $message }}</span> @enderror
                        </div>
                        <div class="form-field">
                            <label class="form-label" for="phone">Téléphone / WhatsApp <span class="req" aria-hidden="true">*</span></label>
                            <input class="form-input" id="phone" name="phone" type="tel" inputmode="tel" autocomplete="tel" required value="{{ old('phone') }}" placeholder="+225 ...">
                            @error('phone') <span class="form-error">{{ $message }}</span> @enderror
                        </div>
                        @if ($onlinePaymentAvailable)
                            <div class="form-field">
                                <label class="form-label" for="email">E-mail</label>
                                <input class="form-input" id="email" name="email" type="email" inputmode="email" autocomplete="email" value="{{ old('email') }}" placeholder="vous@exemple.com" aria-describedby="email-hint">
                                <span class="form-hint" id="email-hint">Requis pour le paiement en ligne, facultatif pour une simple demande.</span>
                                @error('email') <span class="form-error">{{ $message }}</span> @enderror
                            </div>
                        @endif
                        <div class="form-field">
                            <label class="form-label" for="commune">Commune</label>
                            <input class="form-input" id="commune" name="commune" type="text" value="{{ old('commune') }}" placeholder="Cocody, Yopougon…" data-wa-field="commune">
                            @error('commune') <span class="form-error">{{ $message }}</span> @enderror
                        </div>
                        <div class="form-field">
                            <label class="form-label" for="quantity">Quantité <span class="req" aria-hidden="true">*</span></label>
                            <div class="quantity" data-quantity>
                                <div class="quantity__control">
                                    <button type="button" data-qty-step="-1" aria-label="Diminuer la quantité">−</button>
                                    <input id="quantity" name="quantity" type="number" min="1" max="50" value="{{ old('quantity', $quantity) }}" data-wa-field="quantity" data-unit-price="{{ $product->price_amount }}" data-currency="{{ $product->currency }}" data-pay-quantity required>
                                    <button type="button" data-qty-step="1" aria-label="Augmenter la quantité">+</button>
                                </div>
                            </div>
                            @error('quantity') <span class="form-error">{{ $message }}</span> @enderror
                        </div>
                        <div class="form-field form-field--full">
                            <label class="form-label" for="message">Précisions (facultatif)</label>
                            <textarea class="form-textarea" id="message" name="message" rows="3" placeholder="Quartier, repère, horaire de livraison…">{{ old('message') }}</textarea>
                            @error('message') <span class="form-error">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    @if ($onlinePaymentAvailable)
                        <label class="checkbox-row" for="terms">
                            <input type="checkbox" id="terms" name="terms" value="1" @checked(old('terms'))>
                            <span>
                                J’accepte les
                                <a href="{{ route('legal.terms') }}" target="_blank" rel="noopener">conditions générales de vente</a>
                                pour un paiement en ligne. Ma commande reste à confirmer par un conseiller (livraison) avant expédition.
                            </span>
                        </label>
                        @error('terms') <span class="form-error">{{ $message }}</span> @enderror
                    @endif

                    <label class="checkbox-row" for="consent">
                        <input type="checkbox" id="consent" name="consent" value="1" required @checked(old('consent'))>
                        <span>J’accepte d’être contacté(e) par téléphone, WhatsApp ou e-mail au sujet de cette demande. L’envoi d’une simple demande est gratuit et ne déclenche aucun paiement.</span>
                    </label>
                    @error('consent') <span class="form-error">{{ $message }}</span> @enderror

                    <input type="text" name="website" value="" tabindex="-1" autocomplete="off" style="position:absolute;left:-9999px;" aria-hidden="true">

                    <div class="buy-box__actions">
                        @if ($onlinePaymentAvailable)
                            <button class="btn btn--outline btn--lg" type="submit" name="payment_method" value="request">
                                Envoyer la demande
                            </button>
                            <button class="btn btn--primary btn--lg" type="submit" name="payment_method" value="online">
                                Payer en ligne
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="11" width="18" height="10" rx="2"/><path d="M7 11V8a5 5 0 0 1 10 0v3"/></svg>
                            </button>
                        @else
                            <button class="btn btn--primary btn--lg" type="submit" name="payment_method" value="request">
                                Envoyer la demande
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                            </button>
                        @endif
                        <a
                            class="btn btn--whatsapp btn--lg"
                            data-wa-link
                            data-wa-base="https://wa.me/{{ $whatsappNumber }}"
                            data-wa-template="Bonjour Vert Distribution,&#10;&#10;Je souhaite commander le produit Diabliss.&#10;&#10;Produit : {{ $product->name }} ({{ $product->net_weight_label }})&#10;Quantité : {quantity}&#10;Commune : {commune}&#10;&#10;Merci de me confirmer le prix et les modalités de livraison."
                            href="https://wa.me/{{ $whatsappNumber }}"
                            target="_blank"
                            rel="noopener"
                        >
                            Commander sur WhatsApp
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

@if (! empty($flowMedia))
<section class="section" aria-labelledby="titre-media-produit" style="padding-top:clamp(2.25rem,4vw,3.25rem);">
    <div class="container-x">
        <div class="section-head">
            <span class="eyebrow">En images</span>
            <h2 class="h2" id="titre-media-produit">{{ $product->name }} en mouvement</h2>
            <p class="lead">
                Un aperçu 3D et quelques scènes du quotidien pour visualiser le format et ses usages.
                Cliquez sur la vidéo pour la lancer.
            </p>
        </div>

        <div class="flow-product-media">
            <x-flow-video
                :slug="$flowMedia['video']['slug']"
                :ratio="$flowMedia['video']['ratio']"
                :label="$flowMedia['video']['label']"
            />
        </div>

        <div class="flow-gallery-portrait" style="margin-top:clamp(1.6rem,3vw,2.4rem);">
            @foreach ($flowMedia['stills'] as $still)
                <x-flow-image
                    :name="$still['image']"
                    :alt="$still['alt']"
                    :ratio="$still['ratio']"
                    sizes="(max-width: 720px) 100vw, 33vw"
                />
            @endforeach
        </div>
    </div>
</section>
@endif

<section class="section section-ivory" style="padding-top:clamp(2.5rem,5vw,4rem);">
    <div class="container-x">
        <div class="split split--top">
            <div>
                <span class="eyebrow">Composition</span>
                <h2 class="h2" style="margin:.8rem 0 1rem;">Ingrédients</h2>
                <p class="body-copy">{{ $product->composition_summary }}</p>

                @if ($product->ingredients->isNotEmpty())
                    <ul class="feature-list" style="margin-top:1.2rem;">
                        @foreach ($product->ingredients as $ingredient)
                            <li>{{ $ingredient->name }}</li>
                        @endforeach
                    </ul>
                @endif
            </div>

            <div>
                <span class="eyebrow">Nutrition</span>
                <h2 class="h2" style="margin:.8rem 0 1rem;">Valeurs nutritionnelles</h2>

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
                    <div class="alert alert--info" role="note">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8v5M12 16.5v.01"/></svg>
                        <span>Les valeurs nutritionnelles de ce format seront publiées dès réception de la face arrière de l’emballage. Nous ne les estimons pas à partir de l’autre format.</span>
                    </div>
                @endif
            </div>
        </div>

        <div style="margin-top:2.2rem;">
            <h2 class="h4" style="margin:0 0 .6rem;">Description</h2>
            <div class="prose" style="max-width:78ch;">
                @foreach (preg_split('/\n{2,}/', trim($product->description)) as $paragraph)
                    <p>{{ $paragraph }}</p>
                @endforeach
            </div>

            @if ($product->usage_notes)
                <h2 class="h4" style="margin:1.8rem 0 .5rem;">Mode d’emploi</h2>
                <p class="body-copy" style="max-width:78ch;margin:0;">{{ $product->usage_notes }}</p>
            @endif

            <div style="margin-top:1.6rem;">
                @include('partials.warning')
            </div>
        </div>
    </div>
</section>

@if ($related->isNotEmpty())
    <section class="section">
        <div class="container-x">
            <div class="section-head">
                <span class="eyebrow">Aussi disponible</span>
                <h2 class="h2">L’autre format Diabliss</h2>
            </div>
            <div class="product-grid">
                @foreach ($related as $index => $item)
                    @include('partials.product-card', ['product' => $item, 'index' => $index + 1])
                @endforeach
            </div>
        </div>
    </section>
@endif
@endsection
