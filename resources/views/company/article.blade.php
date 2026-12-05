@extends('layouts.app')

@section('title', $article->title . ' | Uniteda Arkato')

@section('content')
    <article class="detail-page">
        <div class="container">
            <nav aria-label="Breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="{{ route('projects.index') }}">Beranda</a></li><li class="breadcrumb-item"><a href="{{ route('company.journal') }}">Kabar</a></li><li class="breadcrumb-item active" aria-current="page">{{ $article->title }}</li></ol></nav>
            <div class="detail-heading"><h1>{{ $article->title }}</h1><div class="detail-badges"><span class="category-badge">{{ $article->category }}</span></div></div>
            @if ($article->image)
                <figure class="detail-figure"><img src="{{ $article->image_url }}" alt="{{ $article->title }}" fetchpriority="high"><figcaption><span>{{ $article->published_at->translatedFormat('d F Y') }}</span>@if ($article->source)<a href="{{ $article->source }}" target="_blank" rel="noopener noreferrer">Sumber berita</a>@endif</figcaption></figure>
            @endif
            <div class="detail-content"><div class="col-lg-8"><h2>Berita perusahaan</h2><p class="project-description">{{ $article->content }}</p><a class="action-button back-button" href="{{ route('company.journal') }}">Kembali ke Kabar</a></div></div>
        </div>
    </article>
@endsection
