@extends('layouts.app')

@section('title', 'Portofolio Proyek | Uniteda Arkato')

@section('content')
    @if ($projects->onFirstPage())
        <section class="portfolio-introduction container" aria-labelledby="page-title">
            <div class="introduction-heading">
                <h1 id="page-title">Portofolio<br>proyek.</h1>
                <div class="introduction-copy">
                    <p>{{ $profile?->description ?? 'Alat berat, tenaga terampil, dan pengalaman lapangan. Mendukung pekerjaan infrastruktur, pertambangan, serta energi Indonesia sejak 1991.' }}</p>
                    <a href="#daftar-proyek" class="text-link">Lihat daftar proyek <span aria-hidden="true">↓</span></a>
                </div>
            </div>
            <div class="project-slideshow" role="region" aria-roledescription="carousel" aria-label="Dokumentasi proyek Arkato">
                <figure class="lead-figure">
                    <div class="slideshow-frame">
                        <img id="slideshow-image" src="{{ asset('image/karian-enhanced.webp') }}" alt="Bendungan Karian, foto diperjelas dengan AI" width="1536" height="1024" fetchpriority="high">
                        <div class="slideshow-counter" aria-hidden="true"><span id="slide-number">01</span> / 04</div>
                    </div>
                    <figcaption>
                        <div class="slide-caption" aria-live="off" aria-atomic="true">
                            <strong id="slide-title">Bendungan Karian</strong>
                            <span id="slide-caption">Rangkasbitung, Banten · 2015–2017</span>
                        </div>
                        <div class="slideshow-controls" hidden>
                            <button type="button" class="slideshow-play is-playing" aria-label="Jeda slideshow"><span class="play-symbol" aria-hidden="true"></span><span class="slideshow-play-label">Jeda</span></button>
                            <button type="button" class="slide-previous" aria-label="Foto sebelumnya">@include('partials.arrow')</button>
                            <button type="button" class="slide-next" aria-label="Foto berikutnya">@include('partials.arrow')</button>
                        </div>
                    </figcaption>
                </figure>
                <div class="slide-selectors" role="group" aria-label="Pilih foto proyek" hidden>
                    <button type="button" aria-label="Foto 1: Bendungan Karian" aria-pressed="true" data-image="{{ asset('image/karian-enhanced.webp') }}" data-title="Bendungan Karian" data-caption="Rangkasbitung, Banten · 2015–2017"><span></span></button>
                    <button type="button" aria-label="Foto 2: Tambang Emas Banyuwangi" aria-pressed="false" data-image="{{ asset('image/banyuwangi-enhanced.webp') }}" data-title="Tambang Emas Banyuwangi" data-caption="Banyuwangi, Jawa Timur"><span></span></button>
                    <button type="button" aria-label="Foto 3: Jalan Tol Solo" aria-pressed="false" data-image="{{ asset('image/solo-enhanced.webp') }}" data-title="Jalan Tol Solo" data-caption="Solo, Jawa Tengah · 2014"><span></span></button>
                    <button type="button" aria-label="Foto 4: Geotermal Rantau Dedap" aria-pressed="false" data-image="{{ asset('image/rantau-dedap-enhanced.webp') }}" data-title="Geotermal Rantau Dedap" data-caption="Desa Segamit, Sumatera Selatan · 2012–2014"><span></span></button>
                </div>
                <p class="slideshow-error" role="status" hidden>Foto belum dapat dimuat. Silakan coba kembali.</p>
                <label class="slideshow-preferences" hidden><input type="checkbox" class="slideshow-motion"> Efek ringan</label>
                <p class="photo-note">Foto slideshow diperjelas dengan AI; detail visual dapat berbeda. Foto arsip asli tersedia pada detail proyek.</p>
            </div>
        </section>
    @endif

    <section class="portfolio-section container" aria-labelledby="daftar-proyek">
        <div class="section-heading">
            @if ($projects->onFirstPage())
                <h2 id="daftar-proyek">Daftar proyek</h2>
            @else
                <h1 id="daftar-proyek">Daftar proyek</h1>
            @endif
            <p>{{ $projects->total() }} proyek <span aria-hidden="true">/</span> Halaman {{ $projects->currentPage() }} dari {{ $projects->lastPage() }}</p>
        </div>

        <div class="row project-grid">
            @forelse ($projects as $project)
                <div class="col-md-6">
                    <article class="project-card h-100">
                        <a class="project-visual" href="{{ route('projects.show', $project->id) }}" aria-label="Lihat dokumentasi {{ $project->nama_project }}">
                            <img src="{{ asset('image/' . $project->image) }}" class="project-thumbnail" alt="Dokumentasi {{ $project->nama_project }}" width="980" height="650" loading="lazy" decoding="async">
                        </a>
                        <div class="project-body">
                            <div class="project-badges">
                                <span class="category-badge">{{ $project->kategori }}</span>
                                <span class="status-badge">{{ $project->status }}</span>
                            </div>
                            <h3>{{ $project->nama_project }}</h3>
                            <p class="project-excerpt">{{ Str::limit($project->deskripsi, 120) }}</p>
                            <div class="project-bottom">
                                <p class="project-technology"><span>Teknologi</span>{{ $project->teknologi }}</p>
                                <a href="{{ route('projects.show', $project->id) }}" class="project-link" aria-label="Detail Proyek {{ $project->nama_project }}">Detail Proyek</a>
                            </div>
                        </div>
                    </article>
                </div>
            @empty
                <div class="col-12">
                    <div class="empty-state">
                        <h3>Belum ada proyek</h3>
                        <p>Data proyek belum tersedia untuk ditampilkan.</p>
                    </div>
                </div>
            @endforelse
        </div>

        <div class="pagination-area">{{ $projects->fragment('daftar-proyek')->links() }}</div>
    </section>

    <section class="about-section" id="tentang" aria-labelledby="about-title">
        <div class="container about-inner">
            <div>
                <p class="section-label">Tentang perusahaan</p>
                <h2 id="about-title">{{ $profile?->company_name ?? 'Uniteda Arkato' }}</h2>
            </div>
            <div class="about-copy">
                <p>{{ $profile?->description ?? 'Berdiri sejak 1 Oktober 1991, Uniteda Arkato bergerak dalam layanan alat berat dan pengelolaan armada.' }}</p>
                <p class="about-description">{{ $profile?->history ?? 'Pengalaman perusahaan mencakup pembangunan jalan tol dan bendungan, pertambangan emas, panas bumi, serta minyak dan gas. Dokumentasi di halaman ini diambil dari portofolio resmi Arkato.' }}</p>
                <a class="text-link" href="{{ route('company.profile') }}">Mengenal Arkato</a>
            </div>
        </div>
    </section>
    @if ($projects->onFirstPage())
        <section class="container home-services" aria-labelledby="services-title">
            <div class="section-heading"><h2 id="services-title">Dukungan untuk pekerjaan Anda</h2></div>
            <a href="{{ route('company.equipment') }}"><h3>Armada alat berat</h3><p>Telusuri katalog, kategori, dan spesifikasi alat.</p>@include('partials.arrow')</a>
            <a href="{{ route('company.profile') }}#tenaga-kerja"><h3>Tenaga kerja</h3><p>Pengembangan keterampilan untuk kebutuhan lapangan.</p>@include('partials.arrow')</a>
            <a href="{{ route('company.safety') }}"><h3>Keselamatan &amp; lingkungan</h3><p>Komitmen K3LL dan dokumentasi keselamatan kerja.</p>@include('partials.arrow')</a>
        </section>
    @endif
@endsection
