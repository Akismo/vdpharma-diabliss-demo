<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\SiteSetting;
use App\Services\Payments\PaymentManager;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentController extends Controller
{
    /**
     * Page de retour après le paiement hébergé SasPay.
     *
     * La redirection de SasPay ne prouve jamais le paiement : l'état réel est
     * revérifié auprès de l'API (GET /checkout-sessions/{id}/status/ puis
     * GET /payments/{id}/verify/ si une transaction est associée).
     */
    public function return(Request $request, string $reference, PaymentManager $payments): View
    {
        $payment = $this->findPayment($reference);
        $this->authorizeToken($payment, (string) $request->query('token', ''));

        if ($payment->isPending()) {
            $payment = $payments->refresh($payment);
        }

        $payment->loadMissing('orderLead.product');

        $lead = $payment->orderLead;
        $product = $lead?->product;

        $productLabel = $product
            ? $product->name.' × '.$lead->quantity
            : (string) $payment->description;

        $whatsappMessage = match ($payment->status) {
            Payment::STATUS_PAID => "Bonjour Vert Distribution,\n\nJ’ai réglé en ligne ma commande {$payment->order_reference} ({$productLabel}) d’un montant de {$payment->formatted_amount}.\nMerci de me confirmer les modalités de livraison.",
            Payment::STATUS_PENDING => "Bonjour Vert Distribution,\n\nJe souhaite vérifier le statut de mon paiement en ligne pour la commande {$payment->order_reference} ({$productLabel}).",
            default => "Bonjour Vert Distribution,\n\nMon paiement en ligne pour la commande {$payment->order_reference} ({$productLabel}) n’a pas abouti. Merci de m’aider à finaliser ma commande.",
        };

        return view('pages.payments.return', [
            'payment' => $payment,
            'lead' => $lead,
            'product' => $product,
            'productLabel' => $productLabel,
            'returnUrl' => route('payments.return', [
                'reference' => $payment->order_reference,
                'token' => $payment->public_token,
            ]),
            'whatsappLink' => SiteSetting::whatsappLink($whatsappMessage),
            'paymentError' => session('payment_error'),
        ]);
    }

    /**
     * Relance le paiement (nouvelle session de checkout SasPay) après un échec,
     * une annulation, une expiration ou une initiation impossible.
     */
    public function retry(Request $request, string $reference, PaymentManager $payments): RedirectResponse
    {
        $payment = $this->findPayment($reference);
        $this->authorizeToken($payment, (string) $request->input('token', ''));

        $returnUrl = route('payments.return', [
            'reference' => $payment->order_reference,
            'token' => $payment->public_token,
        ]);

        if ($payment->isPaid()) {
            return redirect($returnUrl);
        }

        // Une session encore en attente est réutilisée (pas de doublon).
        if ($payment->isPending() && filled($payment->checkout_url)) {
            return redirect()->away($payment->checkout_url);
        }

        $payment->loadMissing('orderLead.product');
        $lead = $payment->orderLead;
        $product = $lead?->product;

        if (! $lead || ! $product || ! $payments->onlinePaymentAvailableFor($product)) {
            return redirect($returnUrl)->with(
                'payment_error',
                'Le paiement en ligne n’est pas disponible pour cette commande pour le moment. Vous pouvez finaliser votre commande via WhatsApp.'
            );
        }

        $payment = $payments->initiate($lead, $product, max(1, (int) $lead->quantity));

        if ($payment->isPending() && filled($payment->checkout_url)) {
            return redirect()->away($payment->checkout_url);
        }

        return redirect($returnUrl)->with(
            'payment_error',
            'Le paiement en ligne n’a pas pu être initié. Vous pouvez réessayer dans quelques instants ou finaliser votre commande via WhatsApp.'
        );
    }

    protected function findPayment(string $reference): Payment
    {
        return Payment::query()->where('order_reference', $reference)->firstOrFail();
    }

    protected function authorizeToken(Payment $payment, string $token): void
    {
        abort_unless(
            $token !== '' && filled($payment->public_token) && hash_equals((string) $payment->public_token, $token),
            404
        );
    }
}
