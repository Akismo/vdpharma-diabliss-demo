@props([
    'slug',
    'ratio' => '16/9',
    'label',
    'autoplay' => false,
])

@php
    $mp4 = 'media/flow/videos/'.$slug.'.mp4';
    $poster = 'media/flow/posters/'.$slug.'.webp';
    [$videoWidth, $videoHeight] = match ($ratio) {
        '9/16' => [720, 1280],
        '4/5' => [720, 900],
        default => [1280, 720],
    };
    $frameStyle = 'aspect-ratio: '.str_replace('/', ' / ', $ratio).';';
@endphp

<figure
    {{ $attributes->class(['flow-video', 'flow-video--autoplay' => $autoplay]) }}
    data-flow-video
    data-autoplay="{{ $autoplay ? '1' : '0' }}"
    data-flow-slug="{{ $slug }}"
>
    <div class="flow-video__frame" style="{{ $frameStyle }}">
        @if ($autoplay)
            <video
                class="flow-video__el"
                autoplay
                muted
                loop
                playsinline
                preload="metadata"
                poster="{{ asset($poster) }}"
                width="{{ $videoWidth }}"
                height="{{ $videoHeight }}"
                aria-label="{{ $label }}"
                data-flow-video-el
            >
                <source src="{{ asset($mp4) }}" type="video/mp4">
                Votre navigateur ne prend pas en charge la lecture vidéo.
                <a href="{{ asset($mp4) }}">Télécharger la vidéo</a>.
            </video>

            <button
                type="button"
                class="flow-video__toggle"
                data-flow-video-toggle
                data-state="playing"
                aria-label="Mettre la vidéo en pause"
            >
                <svg class="flow-video__icon flow-video__icon--pause" width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><rect x="6" y="5" width="4" height="14" rx="1"/><rect x="14" y="5" width="4" height="14" rx="1"/></svg>
                <svg class="flow-video__icon flow-video__icon--play" width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5.5v13a1 1 0 0 0 1.5.86l11-6.5a1 1 0 0 0 0-1.72l-11-6.5A1 1 0 0 0 8 5.5Z"/></svg>
            </button>
        @else
            <video
                class="flow-video__el"
                controls
                muted
                loop
                playsinline
                preload="none"
                poster="{{ asset($poster) }}"
                width="{{ $videoWidth }}"
                height="{{ $videoHeight }}"
                aria-label="{{ $label }}"
                data-flow-video-el
            >
                <source src="{{ asset($mp4) }}" type="video/mp4">
                Votre navigateur ne prend pas en charge la lecture vidéo.
                <a href="{{ asset($mp4) }}">Télécharger la vidéo</a>.
            </video>
        @endif
    </div>
</figure>
