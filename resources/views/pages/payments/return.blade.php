@extends('layouts.app')

@php
    $pageHeading = match ($payment->status) {
        \App\Models\Payment::STATUS_PAID => 'Paiement confirmé',
        \App\Models\Payment::STATUS_PENDING => 'Paiement en attente de confirmation',
        \App\Models\Payment::STATUS_CANCELLED => 'Session de paiement annulée',
        \App\Models\Payment::STATUS_EXPIRED => 'Session de paiement expirée',
        \App\Models\Payment::STATUS_INIT_FAILED => 'Paiement en ligne indisponible',
        default => 'Le paiement n’a pas abouti',
    };

    $failureReason = match ($payment->status) {
        \App\Models\Payment::STATUS_CANCELLED => 'La session de paiement a été annulée avant confirmation.',
        \App\Models\Payment::STATUS_EXPIRED => 'La session de paiement a expiré avant d’être confirmée.',
        \App\Models\Payment::STATUS_INIT_FAILED => 'Le paiement en ligne n’a pas pu être initié auprès de SasPay.',
        default => 'Le paiement en ligne n’a pas été confirmé par SasPay.',
    };

    $charged = $payment->charged_amount !== null ? (float) $payment->charged_amount : null;
    $net = $payment->net_amount !== null ? (float) $payment->net_amount : null;
@endphp

@section('title', $pageHeading.' | '.$siteName)

@section('robots', 'noindex, nofollow')

@section('content')
<section class="section" style="padding-top:clamp(2.5rem,5vw,4rem);">
    <div class="container-x" style="max-width:820px;">
        <div class="panel">
            <span class="eyebrow">Paiement en ligne · SasPay</span>

            <div class="payment-head">
                <span class="payment-head__icon payment-head__icon--{{ $payment->status }}" aria-hidden="true">
                    @if ($payment->isPaid())
                        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="m5 12.5 4.5 4.5L19 7.5"/></svg>
                    @elseif ($payment->isPending())
                        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3.5 2"/></svg>
                    @else
                        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M12 8v5M12 16.5v.01"/></svg>
                    @endif
                </span>
                <div>
                    <h1 class="h1" style="margin:.6rem 0 .5rem;">{{ $pageHeading }}</h1>
                    <p class="lead" style="margin:0;">
                        Référence <strong>{{ $payment->order_reference }}</strong>
                        @if ($lead && $productLabel)
                            — {{ $productLabel }}
                        @endif
                    </p>
                </div>
            </div>

            @if ($paymentError)
                <div class="alert alert--warning" role="alert" style="margin-top:1.2rem;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8v5M12 16.5v.01"/></svg>
                    <span>{{ $paymentError }}</span>
                </div>
            @endif

            @if ($payment->isPaid())
                <div class="alert alert--success" role="status" style="margin-top:1.2rem;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="m8 12.5 2.6 2.6L16 9.5"/></svg>
                    <span>
                        Votre paiement de <strong>{{ $payment->formatted_amount }}</strong> a bien été reçu et vérifié auprès de SasPay.
                        <strong>Votre commande n’est pas encore expédiée :</strong> un conseiller vous contacte pour confirmer les modalités de livraison.
                    </span>
                </div>

                <dl class="spec-grid" style="margin-top:1.3rem;">
                    <div class="spec">
                        <dt>Montant de la commande</dt>
                        <dd>{{ $payment->formatted_amount }}</dd>
                    </div>
                    @if ($charged !== null && abs($charged - (float) $payment->amount) > 0.005)
                        <div class="spec">
                            <dt>Montant débité</dt>
                            <dd>{{ number_format($charged, 0, ',', ' ') }} {{ $payment->currency }}</dd>
                        </div>
                    @endif
                    @if ($net !== null)
                        <div class="spec">
                            <dt>Montant net encaissé</dt>
                            <dd>{{ number_format($net, 0, ',', ' ') }} {{ $payment->currency }}</dd>
                        </div>
                    @endif
                    @if ($payment->paid_at)
                        <div class="spec">
                            <dt>Date du paiement</dt>
                            <dd>{{ $payment->paid_at->format('d/m/Y à H:i') }}</dd>
                        </div>
                    @endif
                    @if ($payment->transaction_reference || $payment->transaction_id)
                        <div class="spec">
                            <dt>Référence de transaction</dt>
                            <dd>{{ $payment->transaction_reference ?: $payment->transaction_id }}</dd>
                        </div>
                    @endif
                    @if ($payment->network)
                        <div class="spec">
                            <dt>Moyen de paiement</dt>
                            <dd>{{ $payment->network }}</dd>
                        </div>
                    @endif
                </dl>

                <div class="buy-box__actions" style="margin-top:1.4rem;">
                    <a class="btn btn--whatsapp btn--lg" href="{{ $whatsappLink }}" target="_blank" rel="noopener">
                        Confirmer la livraison via WhatsApp
                    </a>
                    <a class="btn btn--outline btn--lg" href="{{ route('products.index') }}">Retour aux produits</a>
                </div>
            @elseif ($payment->isPending())
                <div class="alert alert--info" role="status" style="margin-top:1.2rem;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8v5M12 16.5v.01"/></svg>
                    <span>
                        Nous n’avons pas encore reçu de confirmation de SasPay pour le montant de
                        <strong>{{ $payment->formatted_amount }}</strong>. Si vous venez de payer, la confirmation peut prendre
                        quelques instants. <strong>La commande n’est pas considérée comme payée tant que le paiement n’est pas confirmé.</strong>
                    </span>
                </div>

                <p class="small" style="margin-top:1rem;">
                    Cette page vérifie le statut réel auprès de SasPay et se met à jour automatiquement toutes les 10 secondes.
                </p>

                <div class="buy-box__actions" style="margin-top:1.2rem;">
                    @if (filled($payment->checkout_url))
                        <a class="btn btn--primary btn--lg" href="{{ $payment->checkout_url }}">
                            Reprendre le paiement
                        </a>
                    @endif
                    <a class="btn btn--outline btn--lg" href="{{ $returnUrl }}">Vérifier maintenant</a>
                    <a class="btn btn--whatsapp btn--lg" href="{{ $whatsappLink }}" target="_blank" rel="noopener">
                        WhatsApp
                    </a>
                </div>

                @push('scripts')
                    <script>
                        window.setTimeout(function () { window.location.reload(); }, 10000);
                    </script>
                @endpush
            @else
                <div class="alert alert--warning" role="alert" style="margin-top:1.2rem;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8v5M12 16.5v.01"/></svg>
                    <span>
                        {{ $failureReason }}
                        Aucun paiement réussi n’est enregistré pour cette référence : votre commande n’est pas considérée comme payée.
                    </span>
                </div>

                <p class="body-copy" style="margin-top:1rem;">
                    Vous pouvez relancer un paiement en ligne sécurisé via SasPay, ou finaliser votre commande avec un
                    conseiller par WhatsApp. Si un montant a été débité alors que le paiement est indiqué comme échoué,
                    contactez-nous en précisant la référence <strong>{{ $payment->order_reference }}</strong>.
                </p>

                <form method="POST" action="{{ route('payments.retry', ['reference' => $payment->order_reference]) }}" style="margin-top:1.2rem;">
                    @csrf
                    <input type="hidden" name="token" value="{{ $payment->public_token }}">
                    <div class="buy-box__actions">
                        <button class="btn btn--primary btn--lg" type="submit">
                            Réessayer le paiement
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 12a8 8 0 0 1 13.7-5.6L20 8M20 4v4h-4M20 12a8 8 0 0 1-13.7 5.6L4 16M4 20v-4h4"/></svg>
                        </button>
                        <a class="btn btn--whatsapp btn--lg" href="{{ $whatsappLink }}" target="_blank" rel="noopener">
                            Finaliser via WhatsApp
                        </a>
                        <a class="btn btn--outline btn--lg" href="{{ route('products.index') }}">Retour aux produits</a>
                    </div>
                </form>
            @endif

            <div style="margin-top:1.6rem;">
                @include('partials.warning')
            </div>
        </div>
    </div>
</section>
@endsection
