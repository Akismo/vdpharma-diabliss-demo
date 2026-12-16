@props(['faqs', 'limit' => null])

<div class="faq-list">
    @foreach ($faqs->take($limit ?? $faqs->count()) as $faq)
        <details class="faq-item">
            <summary>{{ $faq->question }}</summary>
            <div class="faq-item__answer">
                <p>{{ $faq->answer }}</p>
            </div>
        </details>
    @endforeach
</div>
