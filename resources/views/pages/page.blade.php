@extends('layouts.app')

@section('title', ($page->meta_title ?: $page->title).' | '.$siteName)

@section('description', $page->meta_description ?: $page->subtitle ?: $page->title)

@section('content')
<section class="page-hero">
    <div class="container-x">
        <nav class="breadcrumb" aria-label="Fil d’Ariane">
            <a href="{{ route('home') }}">Accueil</a>
            <span class="breadcrumb__sep" aria-hidden="true">/</span>
            <span aria-current="page">{{ $page->title }}</span>
        </nav>
        <div class="page-hero__inner">
            <span class="eyebrow">{{ $siteName }}</span>
            <h1 class="h1">{{ $page->title }}</h1>
            @if ($page->subtitle)
                <p class="lead">{{ $page->subtitle }}</p>
            @endif
        </div>
    </div>
</section>

<section class="section">
    <div class="container-x">
        <div class="prose">
            {!! $page->body !!}
        </div>
    </div>
</section>
@endsection
