@extends('layouts.app')

@section('title', 'Demande enregistrée | '.$siteName)

@section('robots', 'noindex, nofollow')

@section('content')
<section class="section" style="padding-top:clamp(2.5rem,5vw,4rem);">
    <div class="container-x" style="max-width:820px;">
        @if ($reference)
            <div class="panel">
                <span class="eyebrow">Demande de commande</span>
                <h1 class="h1" style="margin:.9rem 0 .8rem;">Votre demande est enregistrée</h1>
                <p class="lead" style="margin:0 0 1.2rem;">
                    Référence <strong>{{ $reference }}</strong>
                    @if ($productLabel)
                        — {{ $productLabel }}
                    @endif
                </p>

                @if ($paymentError)
                    <div class="alert alert--warning" role="alert" style="margin-bottom:1.2rem;">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8v5M12 16.5v.01"/></svg>
                        <span>{{ $paymentError }}</span>
                    </div>
                @endif

                <div class="alert alert--warning" role="note" style="margin-bottom:1.2rem;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8v5M12 16.5v.01"/></svg>
                    <span>
                        <strong>La commande n’est pas encore confirmée.</strong>
                        Un conseiller vous contacte pour valider la disponibilité, le prix et la livraison.
                        Aucun paiement en ligne n’a été confirmé pour cette demande.
                    </span>
                </div>

                <ol class="feature-list" style="counter-reset:none;">
                    <li>Nous vérifions la disponibilité du format demandé.</li>
                    <li>Nous vous confirmons le prix et les frais de livraison.</li>
                    <li>La commande est préparée après votre accord.</li>
                </ol>

                <div class="buy-box__actions" style="margin-top:1.4rem;">
                    @if ($whatsappLink)
                        <a class="btn btn--whatsapp btn--lg" href="{{ $whatsappLink }}" target="_blank" rel="noopener">
                            Accélérer via WhatsApp
                        </a>
                    @endif
                    <a class="btn btn--outline btn--lg" href="{{ route('products.index') }}">Retour aux produits</a>
                </div>
            </div>
        @else
            <div class="panel">
                <h1 class="h2" style="margin-top:0;">Aucune demande récente</h1>
                <p class="body-copy">
                    Cette page affiche le récapitulatif d’une demande de commande. Si vous arrivez ici
                    directement, commencez par choisir un format.
                </p>
                <div class="buy-box__actions" style="margin-top:1rem;">
                    <a class="btn btn--primary" href="{{ route('products.index') }}">Voir les produits</a>
                    <a class="btn btn--outline" href="{{ route('contact') }}">Nous contacter</a>
                </div>
            </div>
        @endif
    </div>
</section>
@endsection
