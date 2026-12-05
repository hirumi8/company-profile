@extends('layouts.app')

@section('title', 'Profil Perusahaan | Uniteda Arkato')

@section('content')
    <div class="container company-page">
        @include('partials.page-heading', ['label' => 'Profil', 'heading' => $profile?->tagline ?? 'Berawal dari pengalaman lapangan.', 'description' => $profile?->description ?? 'Uniteda Arkato berdiri pada 1 Oktober 1991, dengan layanan alat berat dan pengelolaan armada untuk berbagai sektor di Indonesia.'])
        <div class="profile-photo-row">
            @foreach (config('arkato.profile_images') as $image)
                <img src="{{ asset('image/'.$image) }}" alt="Dokumentasi perusahaan Uniteda Arkato {{ $loop->iteration }}" loading="lazy">
            @endforeach
        </div>
        <section class="editorial-section">
            <h2>Perjalanan Arkato</h2>
            <div class="prose">
                @if ($profile)
                    <p>{{ $profile->company_name }} berdiri pada {{ $profile->founded_at->translatedFormat('j F Y') }}.</p>
                @endif
                <p>{{ $profile?->history ?? 'H. M. Y. Kasmir memulai karier sebagai operator dan mekanik di PT First Indonesian Plant Hire. Pengalaman di berbagai proyek menjadi dasar perjalanan profesionalnya, sebelum menjalankan peran pengawasan, pemasaran, dan operasional.' }}</p>
                <p>Pada 1991, bersama dukungan istrinya, Army Aben, ia mendirikan PT Uniteda Arkato. Nama Arkato menggabungkan Army Aben, Kasmir, dan kata Minang “sakato” yang berarti sepakat.</p>
                <a class="text-link" href="https://arkato.com/profile/history" target="_blank" rel="noopener noreferrer">Baca sejarah di sumber resmi <span class="visually-hidden">(tab baru)</span></a>
            </div>
        </section>
        <section class="editorial-section">
            <h2>Nilai perusahaan</h2>
            <dl class="values-list">
                <div><dt>Attitude</dt><dd>Memperlakukan klien sebagai keluarga dan pekerjaan klien dengan tanggung jawab sendiri.</dd></div>
                <div><dt>Reliability</dt><dd>Menepati komitmen sesuai standar yang disepakati bersama klien.</dd></div>
                <div><dt>Kindness</dt><dd>Bekerja dengan sikap baik untuk mendukung harapan klien.</dd></div>
                <div><dt>Awareness</dt><dd>Menjaga tempat kerja sehat, aman, dan peralatan berfungsi sesuai kebutuhan.</dd></div>
                <div><dt>Team Work</dt><dd>Mengembangkan kemampuan individu melalui budaya kerja sama.</dd></div>
                <div><dt>Organized</dt><dd>Menata kegiatan internal untuk mendukung kinerja perusahaan.</dd></div>
            </dl>
        </section>
        <section class="editorial-section" id="tenaga-kerja">
            <h2>Orang di balik armada</h2>
            <div class="prose">
                <p>Arkato menjelaskan program pelatihan bagi tenaga kerja agar siap menghadapi kebutuhan lapangan di sektor pertambangan, infrastruktur, kehutanan, dan sektor lainnya.</p>
                <p>Kejujuran, kedisiplinan, dan ketekunan menjadi tiga prinsip kerja yang tercantum dalam kebijakan perusahaan.</p>
                <a href="{{ route('company.contact') }}" class="text-link">Hubungi tim Arkato</a>
            </div>
        </section>
        <section class="client-section" aria-labelledby="client-title">
            <div class="section-heading"><h2 id="client-title">Klien dalam perjalanan kami</h2><p>Terdaftar di arsip perusahaan</p></div>
            <div class="client-grid">
                @foreach (config('arkato.clients') as $client)
                    <figure><img src="{{ asset('image/'.$client['image']) }}" alt="{{ $client['name'] }}" width="240" height="140" loading="lazy"><figcaption>{{ $client['name'] }}</figcaption></figure>
                @endforeach
            </div>
            <details class="archive-details"><summary>Daftar klien lainnya</summary><ul class="client-list">@foreach (config('arkato.client_names') as $client)<li>{{ $client }}</li>@endforeach</ul></details>
        </section>
        <p class="source-note">Sumber: <a href="https://arkato.com/profile/vision">nilai perusahaan</a>, <a href="https://arkato.com/profile/working">kebijakan kerja</a>, <a href="https://arkato.com/service/power">tenaga kerja</a>, dan <a href="https://arkato.com/service/client">daftar klien</a> di arkato.com. Daftar klien merupakan catatan sumber, bukan pernyataan hubungan kerja aktif saat ini.</p>
    </div>
@endsection
