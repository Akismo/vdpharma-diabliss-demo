@php
    $current = request()->routeIs(...);
    $links = [
        ['label' => 'Produits', 'route' => 'products.index', 'active' => request()->routeIs('products.*')],
        ['label' => 'Composition', 'route' => 'composition', 'active' => request()->routeIs('composition')],
        ['label' => 'Utilisation', 'route' => 'usage', 'active' => request()->routeIs('usage')],
        ['label' => 'Recettes', 'route' => 'recipes.index', 'active' => request()->routeIs('recipes.*')],
        ['label' => 'À propos', 'route' => 'about', 'active' => request()->routeIs('about')],
        ['label' => 'FAQ', 'route' => 'faq', 'active' => request()->routeIs('faq')],
        ['label' => 'Contact', 'route' => 'contact', 'active' => request()->routeIs('contact')],
    ];
@endphp

<div class="topbar">
    <div class="container-x topbar__inner">
        <span class="topbar__item">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8v5M12 16.5v.01"/></svg>
            Produit alimentaire — ne remplace pas un traitement médical
        </span>
        <span class="topbar__group">
            <span class="topbar__item topbar__item--address">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 21s7-6.4 7-11a7 7 0 1 0-14 0c0 4.6 7 11 7 11Z"/><circle cx="12" cy="10" r="2.5"/></svg>
                {{ $companyAddress }}
            </span>
            <a class="topbar__item" href="{{ \App\Models\SiteSetting::phoneLink($orderPhone) }}">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M6.5 3h3l1.5 4-2 1.5a12 12 0 0 0 5.5 5.5L16 12l4 1.5v3a2 2 0 0 1-2.2 2A16 16 0 0 1 4.5 5.2 2 2 0 0 1 6.5 3Z"/></svg>
                {{ $orderPhone }}
            </a>
        </span>
    </div>
</div>

<header class="site-header" data-site-header>
    <div class="container-x header__inner">
        <a class="brand" href="{{ route('home') }}">
            <span class="brand__mark" aria-hidden="true">VD</span>
            <span class="brand__copy">
                <span class="brand__name">{{ $siteName }}</span>
                <span class="brand__baseline">Diabliss · Abidjan</span>
            </span>
        </a>

        <nav class="nav" aria-label="Navigation principale">
            @foreach ($links as $link)
                <a
                    class="nav__link"
                    href="{{ route($link['route']) }}"
                    @if ($link['active']) aria-current="page" @endif
                >{{ $link['label'] }}</a>
            @endforeach
        </nav>

        <div class="header__actions">
            <a class="header__cta btn btn--primary btn--sm" href="{{ route('products.index') }}">
                Commander
            </a>
            <a class="header__phone" href="{{ \App\Models\SiteSetting::phoneLink($orderPhone) }}">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M6.5 3h3l1.5 4-2 1.5a12 12 0 0 0 5.5 5.5L16 12l4 1.5v3a2 2 0 0 1-2.2 2A16 16 0 0 1 4.5 5.2 2 2 0 0 1 6.5 3Z"/></svg>
                {{ $orderPhone }}
            </a>
            <button
                class="menu-toggle"
                type="button"
                data-menu-toggle
                aria-expanded="false"
                aria-controls="menu-mobile"
                aria-label="Ouvrir le menu"
            >
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
            </button>
        </div>
    </div>

    <div class="mobile-nav" id="menu-mobile" data-mobile-nav>
        <ul class="mobile-nav__list">
            @foreach ($links as $link)
                <li>
                    <a class="mobile-nav__link" href="{{ route($link['route']) }}">
                        {{ $link['label'] }}
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m9 6 6 6-6 6"/></svg>
                    </a>
                </li>
            @endforeach
        </ul>
        <div class="mobile-nav__cta">
            <a class="btn btn--outline" href="{{ \App\Models\SiteSetting::phoneLink($orderPhone) }}">
                Appeler {{ $orderPhone }}
            </a>
        </div>
    </div>
</header>
