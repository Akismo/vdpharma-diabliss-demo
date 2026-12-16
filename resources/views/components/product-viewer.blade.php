@props([
    'modelUrl' => null,
    'posterUrl' => null,
    'alt' => 'Aperçu 3D du produit',
])

<div
    class="viewer3d"
    data-viewer3d
    data-model="{{ $modelUrl }}"
    data-poster="{{ $posterUrl }}"
    aria-label="Visionneuse 3D : {{ $alt }}"
    role="group"
>
    <span class="viewer3d__badge">Vue 3D</span>
    <span class="viewer3d__hint" data-viewer-hint>Glisser pour tourner</span>

    <div class="viewer3d__stage" data-viewer-stage></div>

    <div class="viewer3d__fallback" data-viewer-fallback>
        @if ($posterUrl)
            <img src="{{ $posterUrl }}" alt="{{ $alt }}" width="480" height="480">
        @endif
    </div>

    <div class="viewer3d__loader" aria-hidden="true">
        <span class="viewer3d__spinner"></span>
    </div>

    <div class="viewer3d__toolbar">
        <button class="viewer3d__btn" type="button" data-viewer-reset aria-label="Recentrer la vue">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 12a9 9 0 1 0 3-6.7"/><path d="M3 4v5h5"/></svg>
            <span>Recentrer</span>
        </button>
        <button class="viewer3d__btn" type="button" data-viewer-toggle aria-label="Mettre la rotation en pause" aria-pressed="false">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M9 5v14M15 5v14"/></svg>
            <span data-viewer-toggle-label>Pause</span>
        </button>
    </div>
</div>
