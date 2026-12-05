@extends('layouts.app')

@section('title', 'Keselamatan & Lingkungan | Uniteda Arkato')

@section('content')
    <div class="container company-page">
        @include('partials.page-heading', ['label' => 'Keselamatan', 'heading' => 'Keselamatan di setiap pekerjaan.', 'description' => 'Komitmen Arkato terhadap kesehatan, keselamatan kerja, dan lindungan lingkungan bagi pekerja, mitra, klien, serta masyarakat.'])
        <img class="company-lead-photo" src="{{ asset('image/'.config('arkato.health.0.image')) }}" alt="Dokumentasi kegiatan keselamatan kerja Arkato" width="1440" height="720">
        <section class="editorial-section">
            <h2>Komitmen K3LL</h2>
            <ol class="safety-list">
                <li>Mematuhi ketentuan K3LL yang berlaku di Indonesia.</li>
                <li>Mengadakan pelatihan keselamatan sesuai tugas dan tanggung jawab pekerja.</li>
                <li>Menyediakan perlengkapan keselamatan bagi karyawan.</li>
                <li>Melakukan inspeksi dan audit internal untuk mengenali potensi kecelakaan.</li>
                <li>Membangun tanggung jawab bersama terhadap kesehatan dan keselamatan.</li>
                <li>Mengembangkan prosedur kerja untuk mencegah kecelakaan, menjaga lingkungan, dan mengurangi penggunaan energi.</li>
            </ol>
        </section>
        <section aria-labelledby="safety-archive-title">
            <div class="section-heading"><h2 id="safety-archive-title">Dokumentasi &amp; arsip K3LL</h2></div>
            <p class="source-note">Dokumen berikut mengikuti arsip situs Arkato, termasuk Safety Record 2011–2015. Keberadaan arsip tidak menyatakan sertifikasi masih berlaku.</p>
            <div class="document-grid">
                @foreach (collect(config('arkato.health'))->skip(1) as $item)
                    <figure>
                        <a href="{{ asset('image/'.$item['image']) }}" target="_blank" rel="noopener noreferrer" aria-label="Buka {{ $item['title'] }} {{ $loop->iteration }} (tab baru)"><img src="{{ asset('image/'.$item['image']) }}" alt="{{ $item['title'] }} {{ $loop->iteration }}" loading="lazy"></a>
                        <figcaption>{{ $item['title'] }}</figcaption>
                    </figure>
                @endforeach
            </div>
        </section>
        <p class="source-note">Sumber: <a href="https://arkato.com/health">Health &amp; Safety — Arkato</a>.</p>
    </div>
@endsection
