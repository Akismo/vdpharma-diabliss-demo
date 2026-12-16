@props(['compact' => false])

<div class="notice" role="note">
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 9v4M12 17v.01"/><path d="M10.3 3.9 2.5 17.4A1.6 1.6 0 0 0 3.9 20h16.2a1.6 1.6 0 0 0 1.4-2.6L13.7 3.9a1.9 1.9 0 0 0-3.4 0Z"/></svg>
    <span>
        <strong>Avertissement.</strong>
        {{ $productWarning }}
    </span>
</div>
