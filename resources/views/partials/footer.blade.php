@php
    $showTerms = \App\Models\Page::query()
        ->where('slug', 'conditions-generales-vente')
        ->where('is_published', true)
        ->exists();
@endphp

<footer class="site-footer">
    <div class="container-x">
        <div class="footer__grid">
            <div class="footer__brand">
                <a class="brand" href="{{ route('home') }}">
                    <span class="brand__mark" aria-hidden="true">VD</span>
                    <span class="brand__copy">
                        <span class="brand__name">{{ $siteName }}</span>
                        <span class="brand__baseline">Diabliss · Abidjan</span>
                    </span>
                </a>
                <p class="footer__disclaimer">
                    {{ $companyName }} distribue Diabliss à Abidjan. Diabliss est un produit alimentaire :
                    il ne remplace pas un traitement médical. Les personnes vivant avec un diabète doivent
                    prendre en compte les glucides consommés et demander conseil à leur professionnel de santé.
                </p>
            </div>

            <div>
                <h2 class="footer__title">Produits</h2>
                <ul class="footer__list">
                    @foreach ($navProducts as $navProduct)
                        <li><a href="{{ route('products.show', $navProduct) }}">{{ $navProduct->name }}</a></li>
                    @endforeach
                    <li><a href="{{ route('composition') }}">Composition</a></li>
                    <li><a href="{{ route('usage') }}">Utilisation</a></li>
                    <li><a href="{{ route('recipes.index') }}">Recettes</a></li>
                </ul>
            </div>

            <div>
                <h2 class="footer__title">Informations</h2>
                <ul class="footer__list">
                    <li><a href="{{ route('about') }}">À propos</a></li>
                    <li><a href="{{ route('faq') }}">Questions fréquentes</a></li>
                    <li><a href="{{ route('contact') }}">Contact</a></li>
                    <li><a href="{{ route('legal.mentions') }}">Mentions légales</a></li>
                    <li><a href="{{ route('legal.privacy') }}">Confidentialité</a></li>
                    @if ($showTerms)
                        <li><a href="{{ route('legal.terms') }}">Conditions de vente</a></li>
                    @endif
                </ul>
            </div>

            <div class="footer__contact-col">
                <h2 class="footer__title">Commandes</h2>
                <div class="footer__contact">
                    <span><strong>WhatsApp</strong><br><a href="{{ \App\Models\SiteSetting::whatsappLink('Bonjour Vert Distribution, je souhaite commander Diabliss.') }}" target="_blank" rel="noopener">{{ $orderPhone }}</a></span>
                    <span><strong>Accueil</strong><br><a href="{{ \App\Models\SiteSetting::phoneLink($contactPhone) }}">{{ $contactPhone }}</a></span>
                    <span><strong>E-mail</strong><br><a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a></span>
                    <span><strong>Adresse</strong><br>{{ $companyAddress }}</span>
                </div>
            </div>
        </div>

        <div class="footer__bottom">
            <span>© <span data-current-year>{{ date('Y') }}</span> {{ $companyName }}. Tous droits réservés.</span>
            <span class="footer__legal">
                <a href="{{ route('legal.mentions') }}">Mentions légales</a>
                <a href="{{ route('legal.privacy') }}">Confidentialité</a>
                <a href="{{ route('sitemap') }}">Plan du site</a>
            </span>
        </div>
    </div>
</footer>
