<?php

namespace App\Http\Controllers;

use App\Models\OrderLead;
use App\Models\Product;
use App\Models\SiteSetting;
use App\Services\Payments\PaymentManager;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class OrderLeadController extends Controller
{
    public function store(Request $request, PaymentManager $payments): RedirectResponse
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'customer_name' => ['required', 'string', 'min:2', 'max:120'],
            'phone' => ['required', 'string', 'min:8', 'max:30'],
            'email' => ['nullable', 'required_if:payment_method,online', 'email', 'max:190'],
            'commune' => ['nullable', 'string', 'max:80'],
            'quantity' => ['required', 'integer', 'min:1', 'max:50'],
            'message' => ['nullable', 'string', 'max:1000'],
            'payment_method' => ['nullable', 'string', 'in:request,online'],
            'consent' => ['accepted'],
            'terms' => ['nullable', 'accepted_if:payment_method,online'],
            'website' => ['prohibited'],
        ], [
            'customer_name.required' => 'Merci d’indiquer votre nom.',
            'phone.required' => 'Merci d’indiquer un numéro de téléphone pour vous joindre.',
            'phone.min' => 'Le numéro de téléphone semble incomplet.',
            'email.required_if' => 'Merci d’indiquer votre e-mail pour le paiement en ligne.',
            'email.email' => 'L’adresse e-mail semble invalide.',
            'quantity.min' => 'La quantité minimale est de 1.',
            'payment_method.in' => 'Le mode de commande choisi n’est pas valide.',
            'consent.accepted' => 'Merci d’accepter d’être contacté(e) au sujet de cette demande.',
            'terms.accepted_if' => 'Merci d’accepter les conditions générales de vente pour payer en ligne.',
        ]);

        $product = Product::query()->published()->findOrFail($data['product_id']);
        $paymentMethod = $data['payment_method'] ?? 'request';
        $isOnline = $paymentMethod === 'online';

        if ($isOnline && ! $payments->onlinePaymentAvailableFor($product)) {
            throw ValidationException::withMessages([
                'payment_method' => 'Le paiement en ligne n’est pas disponible pour ce produit pour le moment. Vous pouvez envoyer une demande de commande ou commander via WhatsApp.',
            ]);
        }

        $lead = OrderLead::create([
            'product_id' => $product->id,
            'customer_name' => $data['customer_name'],
            'phone' => $data['phone'],
            'email' => $data['email'] ?? null,
            'commune' => $data['commune'] ?? null,
            'quantity' => $data['quantity'],
            'message' => $data['message'] ?? null,
            'source' => $isOnline ? 'online_payment' : 'product_page',
            'status' => OrderLead::STATUS_NEW,
            'marketing_consent' => false,
            'terms_accepted_at' => $isOnline ? now() : null,
            'ip_hash' => hash('sha256', (string) $request->ip()),
        ]);

        $modeLabel = $isOnline
            ? 'Paiement en ligne demandé (SasPay) — confirmation à vérifier'
            : 'Demande de contact (aucun paiement en ligne)';

        try {
            Mail::raw(
                "Nouvelle demande de commande (non confirmée)\n\n"
                ."Référence : {$lead->reference}\n"
                ."Produit : {$product->name} ({$product->net_weight_label})\n"
                ."Quantité : {$lead->quantity}\n"
                ."Mode : {$modeLabel}\n"
                ."Nom : {$lead->customer_name}\n"
                ."Téléphone : {$lead->phone}\n"
                .'E-mail : '.($lead->email ?: '—')."\n"
                .'Commune : '.($lead->commune ?: '—')."\n"
                .'Message : '.($lead->message ?: '—')."\n\n"
                .'La commande doit être confirmée par téléphone ou WhatsApp.',
                fn ($message) => $message
                    ->to(SiteSetting::get('admin_notification_email', config('vdpharma.company.email')))
                    ->subject('[VD Pharma] Demande de commande '.$lead->reference)
            );
        } catch (\Throwable $e) {
            Log::warning('Notification e-mail de commande impossible : '.$e->getMessage());
        }

        if ($isOnline) {
            $payment = $payments->initiate($lead, $product, (int) $lead->quantity);

            if ($payment->isPending() && filled($payment->checkout_url)) {
                // Redirection vers la page de paiement hébergée SasPay.
                return redirect()->away($payment->checkout_url);
            }

            $whatsappMessage = $product->whatsappMessage($lead->quantity, $lead->commune);
            $whatsappMessage .= "\n\nRéférence de la demande : ".$lead->reference;
            $whatsappMessage .= "\nNom : ".$lead->customer_name;
            $whatsappMessage .= "\nPaiement en ligne indisponible : je souhaite finaliser ma commande.";

            return redirect()
                ->route('orders.received', ['reference' => $lead->reference])
                ->with('order_reference', $lead->reference)
                ->with('order_whatsapp', SiteSetting::whatsappLink($whatsappMessage))
                ->with('order_product', $product->name.' — '.$product->net_weight_label)
                ->with('payment_error', 'Le paiement en ligne n’a pas pu être initié. Votre demande a bien été enregistrée : vous pouvez finaliser la commande via WhatsApp ou attendre qu’un conseiller vous contacte.');
        }

        $whatsappMessage = $product->whatsappMessage($lead->quantity, $lead->commune);
        $whatsappMessage .= "\n\nRéférence de la demande : ".$lead->reference;
        $whatsappMessage .= "\nNom : ".$lead->customer_name;

        return redirect()
            ->route('orders.received', ['reference' => $lead->reference])
            ->with('order_reference', $lead->reference)
            ->with('order_whatsapp', SiteSetting::whatsappLink($whatsappMessage))
            ->with('order_product', $product->name.' — '.$product->net_weight_label);
    }

    public function received(): View
    {
        return view('pages.orders.received', [
            'reference' => session('order_reference'),
            'whatsappLink' => session('order_whatsapp'),
            'productLabel' => session('order_product'),
            'paymentError' => session('payment_error'),
        ]);
    }
}
