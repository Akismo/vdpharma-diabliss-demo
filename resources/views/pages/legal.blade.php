@extends('layouts.app')

@section('title', $title.' | '.$siteName)

@php
    $description = $page?->meta_description ?: 'Informations légales et réglementaires du site '.$siteName.', édité par '.$companyName.'.';
@endphp
@section('description', $description)

@section('robots', $page && $page->is_published ? 'index, follow' : 'noindex, nofollow')

@section('content')
<section class="page-hero">
    <div class="container-x">
        <nav class="breadcrumb" aria-label="Fil d’Ariane">
            <a href="{{ route('home') }}">Accueil</a>
            <span class="breadcrumb__sep" aria-hidden="true">/</span>
            <span aria-current="page">{{ $title }}</span>
        </nav>
        <div class="page-hero__inner">
            <span class="eyebrow">Informations légales</span>
            <h1 class="h1">{{ $title }}</h1>
        </div>
    </div>
</section>

<section class="section">
    <div class="container-x">
        <div class="prose">
            @if ($page && $page->is_published && filled($page->body))
                {!! $page->body !!}
            @else
                <div class="alert alert--info" role="note">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8v5M12 16.5v.01"/></svg>
                    <span>Ce document n’a pas encore été publié. Pour toute question, écrivez à <a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a>.</span>
                </div>
            @endif
        </div>

        <p class="source-note" style="margin-top:2rem;">
            Dernière mise à jour : {{ $page?->updated_at?->translatedFormat('d F Y') ?? 'document en attente' }}.
        </p>
    </div>
</section>
@endsection
