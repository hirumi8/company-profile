@extends('layouts.app')

@section('title', $project->nama_project . ' | Uniteda Arkato')

@section('content')
    <article class="detail-page">
        <div class="container">
            <nav aria-label="Breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="{{ route('projects.index') }}">Beranda</a></li><li class="breadcrumb-item"><a href="{{ route('projects.index') }}#daftar-proyek">Portofolio</a></li><li class="breadcrumb-item active" aria-current="page">Detail Proyek</li></ol></nav>
            <div class="detail-heading">
                <h1>{{ $project->nama_project }}</h1>
                <div class="detail-badges"><span class="category-badge">{{ $project->kategori }}</span><span class="status-badge">{{ $project->status }}</span></div>
            </div>
            <figure class="detail-figure"><img src="{{ asset('image/' . $project->image) }}" alt="Dokumentasi {{ $project->nama_project }}" width="980" height="650" fetchpriority="high"><figcaption><span>Dokumentasi proyek</span><span>Sumber: Uniteda Arkato</span></figcaption></figure>
            <div class="row g-5 detail-content">
                <div class="col-lg-7"><h2>Deskripsi Proyek</h2><p class="project-description">{{ $project->deskripsi }}</p><a class="action-button back-button" href="{{ route('projects.index') }}#daftar-proyek">@include('partials.arrow') Kembali ke Beranda</a></div>
                <div class="col-lg-4 offset-lg-1"><aside class="project-info" aria-labelledby="info-title"><h2 id="info-title">Informasi Proyek</h2><dl><div><dt>Kategori</dt><dd>{{ $project->kategori }}</dd></div><div><dt>Teknologi</dt><dd>{{ $project->teknologi }}</dd></div><div><dt>Status</dt><dd>{{ $project->status }}</dd></div><div><dt>Dibuat pada</dt><dd>{{ $project->created_at->translatedFormat('d F Y, H:i') }} WIB</dd></div></dl><p class="info-note">Waktu pembuatan adalah waktu pencatatan di aplikasi. Spesifikasi teknologi dan status terbaru tidak dirinci pada situs sumber.</p><a class="text-link" href="https://arkato.com/service/experience" target="_blank" rel="noopener noreferrer">Lihat sumber <span class="visually-hidden">(tab baru)</span></a></aside></div>
            </div>
            @if (isset(config('arkato.project_gallery')[$project->image]))
                <section class="project-gallery" aria-labelledby="gallery-title">
                    <div class="section-heading"><h2 id="gallery-title">Dokumentasi lapangan</h2><p>Foto arsip asli Arkato</p></div>
                    <div class="gallery-grid">
                        @foreach (config('arkato.project_gallery')[$project->image] as $photo)
                            <figure><a href="{{ asset('image/'.$photo) }}" target="_blank" rel="noopener noreferrer"><img src="{{ asset('image/'.$photo) }}" alt="Dokumentasi {{ $project->nama_project }}, foto {{ $loop->iteration + 1 }}" width="980" height="650" loading="lazy"><span class="visually-hidden">Buka foto (tab baru)</span></a></figure>
                        @endforeach
                    </div>
                </section>
            @endif
        </div>
    </article>
@endsection
