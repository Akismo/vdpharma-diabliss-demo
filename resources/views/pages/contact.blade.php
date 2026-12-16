@extends('layouts.app')

@section('title', 'Contact — commandes Diabliss à Abidjan | VD Pharma')

@section('description', 'Contactez Vert Distribution SARL.U pour commander Diabliss à Abidjan : WhatsApp +225 07 77 05 70 15, téléphone +225 07 99 10 76 43, e-mail.')

@section('content')
<section class="page-hero">
    <div class="container-x">
        <nav class="breadcrumb" aria-label="Fil d’Ariane">
            <a href="{{ route('home') }}">Accueil</a>
            <span class="breadcrumb__sep" aria-hidden="true">/</span>
            <span aria-current="page">Contact</span>
        </nav>
        <div class="page-hero__inner">
            <span class="eyebrow">Contact</span>
            <h1 class="h1">Parlons de votre commande</h1>
            <p class="lead">
                Pour commander, vérifier la disponibilité ou poser une question, WhatsApp reste
                le canal le plus rapide. Le formulaire fonctionne aussi, nous répondons ensuite.
            </p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container-x contact-grid">
        <div class="panel">
            @if (session('contact_status'))
                <div class="form-alert form-alert--success" role="status" style="margin-bottom:1.2rem;">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m5 12 5 5L20 6"/></svg>
                    <span>
                        {{ session('contact_status') }}
                        @if (session('contact_reference'))
                            <br><strong>Référence : {{ session('contact_reference') }}</strong>
                        @endif
                    </span>
                </div>
            @endif

            @if ($errors->any())
                <div class="form-alert form-alert--error" role="alert" style="margin-bottom:1.2rem;">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8v5M12 16.5v.01"/></svg>
                    <span>Merci de vérifier les champs signalés ci-dessous.</span>
                </div>
            @endif

            <h2 class="h3" style="margin:0 0 1rem;">Envoyer un message</h2>

            <form method="POST" action="{{ route('contact.store') }}" class="stack" style="--stack-gap:.9rem;">
                @csrf
                <div class="form-grid">
                    <div class="form-field">
                        <label class="form-label" for="name">Nom <span class="req" aria-hidden="true">*</span></label>
                        <input class="form-input" id="name" name="name" type="text" autocomplete="name" required value="{{ old('name') }}" @error('name') aria-invalid="true" @enderror>
                        @error('name') <span class="form-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-field">
                        <label class="form-label" for="phone">Téléphone</label>
                        <input class="form-input" id="phone" name="phone" type="tel" inputmode="tel" autocomplete="tel" value="{{ old('phone') }}" @error('phone') aria-invalid="true" @enderror>
                        @error('phone') <span class="form-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-field form-field--full">
                        <label class="form-label" for="email">E-mail</label>
                        <input class="form-input" id="email" name="email" type="email" autocomplete="email" value="{{ old('email') }}" @error('email') aria-invalid="true" @enderror>
                        <span class="form-hint">Indiquez un e-mail ou un téléphone pour que nous puissions répondre.</span>
                        @error('email') <span class="form-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-field form-field--full">
                        <label class="form-label" for="subject">Objet <span class="req" aria-hidden="true">*</span></label>
                        <input class="form-input" id="subject" name="subject" type="text" required value="{{ old('subject') }}" @error('subject') aria-invalid="true" @enderror placeholder="Commande, question produit, livraison…">
                        @error('subject') <span class="form-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-field form-field--full">
                        <label class="form-label" for="message">Message <span class="req" aria-hidden="true">*</span></label>
                        <textarea class="form-textarea" id="message" name="message" rows="6" required @error('message') aria-invalid="true" @enderror>{{ old('message') }}</textarea>
                        @error('message') <span class="form-error">{{ $message }}</span> @enderror
                    </div>
                </div>

                <label class="checkbox-row" for="consent">
                    <input type="checkbox" id="consent" name="consent" value="1" required @checked(old('consent'))>
                    <span>J’accepte que mes coordonnées soient utilisées pour répondre à ce message, conformément à la <a href="{{ route('legal.privacy') }}" style="text-decoration:underline;">politique de confidentialité</a>.</span>
                </label>
                @error('consent') <span class="form-error">{{ $message }}</span> @enderror

                <input type="text" name="website" value="" tabindex="-1" autocomplete="off" style="position:absolute;left:-9999px;" aria-hidden="true">

                <button class="btn btn--primary btn--lg" type="submit">
                    Envoyer le message
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                </button>
                <p class="form-hint">Ce formulaire est gratuit et sans paiement. Les commandes sont confirmées par un conseiller.</p>
            </form>
        </div>

        <div>
            <div class="panel panel--ivory">
                <h2 class="h3" style="margin:0 0 1rem;">Coordonnées</h2>

                <div class="contact-line">
                    <span class="contact-line__icon">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 21s7-6.4 7-11a7 7 0 1 0-14 0c0 4.6 7 11 7 11Z"/><circle cx="12" cy="10" r="2.5"/></svg>
                    </span>
                    <div><strong>Adresse</strong><br>{{ $companyAddress }}</div>
                </div>
                <div class="contact-line">
                    <span class="contact-line__icon">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12.04 2a9.9 9.9 0 0 0-8.5 15L2 22l5.14-1.5A9.9 9.9 0 1 0 12.04 2Zm5.8 14.1c-.25.7-1.4 1.3-2 1.35-.55.05-1.2.1-3.45-.85-2.7-1.15-4.4-3.95-4.55-4.15-.15-.2-1.1-1.5-1.1-2.85s.7-2 .95-2.3c.25-.3.55-.35.75-.35h.55c.15 0 .4-.05.6.45.25.6.85 2.05.9 2.2.05.15.1.3 0 .5-.1.2-.15.3-.3.5-.15.2-.3.4-.45.55-.15.15-.3.3-.15.6.15.3.7 1.15 1.5 1.85 1.05.9 1.9 1.2 2.2 1.35.3.15.45.1.6-.05.15-.15.7-.8.9-1.1.2-.3.4-.25.65-.15.25.1 1.7.8 2 .95.3.15.5.2.55.3.05.1.05.6-.2 1.3Z"/></svg>
                    </span>
                    <div><strong>WhatsApp commandes</strong><br><a href="{{ \App\Models\SiteSetting::whatsappLink('Bonjour Vert Distribution, je souhaite commander Diabliss.') }}" target="_blank" rel="noopener">{{ $orderPhone }}</a></div>
                </div>
                <div class="contact-line">
                    <span class="contact-line__icon">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M6.5 3h3l1.5 4-2 1.5a12 12 0 0 0 5.5 5.5L16 12l4 1.5v3a2 2 0 0 1-2.2 2A16 16 0 0 1 4.5 5.2 2 2 0 0 1 6.5 3Z"/></svg>
                    </span>
                    <div><strong>Téléphone accueil</strong><br><a href="{{ \App\Models\SiteSetting::phoneLink($contactPhone) }}">{{ $contactPhone }}</a></div>
                </div>
                <div class="contact-line">
                    <span class="contact-line__icon">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m4 7 8 6 8-6"/></svg>
                    </span>
                    <div><strong>E-mail</strong><br><a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a></div>
                </div>
                <div class="contact-line">
                    <span class="contact-line__icon">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                    </span>
                    <div><strong>Horaires</strong><br>{{ $openingHours }}</div>
                </div>
            </div>

            <div style="margin-top:1.2rem;">
                @include('partials.warning')
            </div>
        </div>
    </div>
</section>
@endsection
