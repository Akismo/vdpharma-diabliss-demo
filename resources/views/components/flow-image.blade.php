@props([
    'name',
    'alt',
    'ratio' => '4/5',
    'sizes' => '(max-width: 720px) 100vw, 33vw',
])

@php
    $img480 = asset('media/flow/images/'.$name.'-480.webp');
    $img800 = asset('media/flow/images/'.$name.'-800.webp');
    $height = $ratio === '16/9' ? 450 : 1000;
    $frameStyle = 'aspect-ratio: '.str_replace('/', ' / ', $ratio).';';
@endphp

<figure {{ $attributes->class(['flow-image']) }}>
    <div class="flow-image__frame" style="{{ $frameStyle }}">
        <img
            src="{{ $img800 }}"
            srcset="{{ $img480 }} 480w, {{ $img800 }} 800w"
            sizes="{{ $sizes }}"
            width="800"
            height="{{ $height }}"
            alt="{{ $alt }}"
            loading="lazy"
            decoding="async"
        >
    </div>
</figure>
