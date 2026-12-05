@extends('layouts.app')

@section('title', 'Kabar & Dokumentasi | Uniteda Arkato')

@section('content')
    <div class="container company-page">
        @include('partials.page-heading', ['label' => 'Kabar', 'heading' => 'Kehidupan di Arkato.', 'description' => 'Berita perusahaan, kegiatan karyawan, pelatihan, dan kontribusi kepada masyarakat dari arsip resmi Arkato.'])
        <div class="journal-grid">
            @foreach ($articles as $article)
                <article class="journal-card">
                    <a href="{{ $article['url'] }}" @if($article['source']) target="_blank" rel="noopener noreferrer" @endif aria-label="Baca {{ $article['title'] }}"><img src="{{ $article['image_url'] }}" alt="{{ $article['title'] }}" width="800" height="560" loading="lazy"></a>
                    <p class="article-meta">{{ $article['category'] }} <span aria-hidden="true">/</span> <time datetime="{{ $article['date'] }}">{{ \Carbon\Carbon::parse($article['date'])->translatedFormat('d F Y') }}</time></p>
                    <h2><a href="{{ $article['url'] }}" @if($article['source']) target="_blank" rel="noopener noreferrer" @endif>{{ $article['title'] }}@if($article['source'])<span class="visually-hidden"> (tab baru)</span>@endif</a></h2>
                    <p>{{ $article['excerpt'] }}</p>
                    <a class="text-link" href="{{ $article['url'] }}" @if($article['source']) target="_blank" rel="noopener noreferrer" @endif>{{ $article['source'] ? 'Baca di Arkato' : 'Baca selengkapnya' }} @if($article['source'])<span class="visually-hidden">(tab baru)</span>@endif</a>
                </article>
            @endforeach
        </div>
        <section class="gallery-section" id="galeri">
            <div class="section-heading"><h2>Galeri perusahaan</h2><p>Dokumentasi dari arkato.com</p></div>
            <div class="gallery-grid">
                @foreach (config('arkato.gallery') as $photo)
                    <figure><a href="{{ asset('image/'.$photo['image']) }}" target="_blank" rel="noopener noreferrer"><img src="{{ asset('image/'.$photo['image']) }}" alt="{{ $photo['title'] }}" loading="lazy"><span class="visually-hidden">Buka foto (tab baru)</span></a><figcaption>{{ $photo['title'] }}</figcaption></figure>
                @endforeach
            </div>
        </section>
        <p class="source-note">Judul dan tanggal mengikuti <a href="https://arkato.com/news">arsip berita</a> dan <a href="https://arkato.com/activity">kegiatan Arkato</a>. Foto berasal dari <a href="https://arkato.com/gallery">galeri perusahaan</a> dan <a href="https://arkato.com/service/experience">dokumentasi proyek</a>.</p>
    </div>
@endsection
