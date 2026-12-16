<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function show(): View
    {
        return view('pages.contact');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['nullable', 'email', 'max:150', 'required_without:phone'],
            'phone' => ['nullable', 'string', 'min:8', 'max:30', 'required_without:email'],
            'subject' => ['required', 'string', 'min:3', 'max:150'],
            'message' => ['required', 'string', 'min:10', 'max:3000'],
            'consent' => ['accepted'],
            'website' => ['prohibited'],
        ], [
            'name.required' => 'Merci d’indiquer votre nom.',
            'email.required_without' => 'Indiquez un e-mail ou un numéro de téléphone.',
            'phone.required_without' => 'Indiquez un e-mail ou un numéro de téléphone.',
            'subject.required' => 'Merci de préciser l’objet de votre message.',
            'message.required' => 'Merci d’écrire votre message.',
            'message.min' => 'Votre message est trop court (10 caractères minimum).',
            'consent.accepted' => 'Merci d’accepter l’utilisation de vos coordonnées pour vous répondre.',
        ]);

        $contact = ContactMessage::create([
            'name' => $data['name'],
            'email' => $data['email'] ?? null,
            'phone' => $data['phone'] ?? null,
            'subject' => $data['subject'],
            'message' => $data['message'],
            'status' => ContactMessage::STATUS_NEW,
            'ip_hash' => hash('sha256', (string) $request->ip()),
        ]);

        try {
            Mail::raw(
                "Nouveau message depuis le site VD Pharma\n\n"
                ."Nom : {$contact->name}\n"
                .'E-mail : '.($contact->email ?: '—')."\n"
                .'Téléphone : '.($contact->phone ?: '—')."\n"
                ."Objet : {$contact->subject}\n\n"
                .$contact->message,
                fn ($message) => $message
                    ->to(SiteSetting::get('admin_notification_email', config('vdpharma.company.email')))
                    ->subject('[VD Pharma] '.$contact->subject)
            );
        } catch (\Throwable $e) {
            Log::warning('Notification e-mail du formulaire de contact impossible : '.$e->getMessage());
        }

        return redirect()
            ->route('contact')
            ->with('contact_status', 'Votre message a bien été enregistré. Nous vous répondrons dans les meilleurs délais.')
            ->with('contact_reference', 'MSG-'.str_pad((string) $contact->id, 5, '0', STR_PAD_LEFT));
    }
}
