@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <div class="admin-page-heading">
        <div><p class="admin-eyebrow">RINGKASAN</p><h1>Dashboard</h1><p>Kelola konten website Uniteda Arkato.</p></div>
        <a class="admin-button" href="{{ route('admin.articles.create') }}">Tambah berita</a>
    </div>
    <section class="admin-stat-grid" aria-label="Ringkasan data">
        <article class="admin-stat"><span>Berita</span><strong>{{ $articleCount }}</strong><a href="{{ route('admin.articles.index') }}">Kelola berita</a></article>
        <article class="admin-stat"><span>Armada &amp; layanan</span><strong>{{ $equipmentCount }}</strong><a href="{{ route('admin.equipment.index') }}">Kelola armada</a></article>
        <article class="admin-stat"><span>Proyek publik</span><strong>{{ $projectCount }}</strong><a href="{{ route('projects.index') }}">Lihat portofolio</a></article>
    </section>
    <section class="admin-panel">
        <div class="admin-panel-heading"><h2>Berita terbaru</h2><a href="{{ route('admin.articles.index') }}">Lihat semua</a></div>
        @forelse ($latestArticles as $article)
            <div class="admin-list-row"><div><strong>{{ $article->title }}</strong><span>{{ $article->published_at->translatedFormat('d F Y') }} · {{ $article->category }}</span></div><a href="{{ route('admin.articles.edit', $article) }}">Ubah</a></div>
        @empty
            <p class="admin-empty">Belum ada berita. Mulai dengan menambahkan berita pertama.</p>
        @endforelse
    </section>
    <section class="admin-panel admin-profile-summary">
        <div><p class="admin-eyebrow">PROFIL PERUSAHAAN</p><h2>{{ $profile?->company_name ?? 'Profil belum tersedia' }}</h2><p>{{ $profile?->tagline }}</p></div>
        <a class="admin-button admin-button-outline" href="{{ route('admin.profile.edit') }}">Ubah profil</a>
    </section>
@endsection
