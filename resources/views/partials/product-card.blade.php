@props([
    'product',
    'index' => null,
])

<article class="product-card">
    <a class="product-card__media" href="{{ route('products.show', $product) }}" tabindex="-1" aria-hidden="true">
        @if ($index)
            <span class="product-card__index">N° {{ str_pad((string) $index, 2, '0', STR_PAD_LEFT) }}</span>
        @endif
        <img
            src="{{ $product->primary_image_url }}"
            alt=""
            width="420"
            height="584"
            loading="lazy"
            decoding="async"
        >
    </a>
    <div class="product-card__body">
        <span class="chip chip--outline">{{ $product->format_label }}</span>
        <h2 class="product-card__title">
            <a href="{{ route('products.show', $product) }}">{{ $product->name }}</a>
        </h2>
        <p class="product-card__desc">{{ $product->short_description }}</p>
        <div class="product-card__meta">
            <span class="chip chip--green">{{ $product->net_weight_label }}</span>
            @if ($product->presentation_label)
                <span class="chip chip--outline">{{ $product->presentation_label }}</span>
            @endif
            <span class="chip chip--{{ $product->availability_tone }}">{{ $product->availability_label }}</span>
        </div>
        <div class="stack" style="--stack-gap: .35rem;">
            @if ($product->price_is_pending)
                <span class="price__pending">Prix à confirmer</span>
            @else
                <p class="price">
                    <span class="price__amount">{{ $product->display_price }}</span>
                </p>
            @endif
            <a class="link-arrow" href="{{ route('products.show', $product) }}">
                Voir la fiche produit
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
            </a>
        </div>
    </div>
</article>
