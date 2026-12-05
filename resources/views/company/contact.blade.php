@extends('layouts.app')

@section('title', 'Hubungi Arkato | Uniteda Arkato')

@section('content')
    <div class="container company-page">
        @include('partials.page-heading', ['label' => 'Kontak', 'heading' => 'Mari bicarakan kebutuhan Anda.', 'description' => 'Hubungi kantor pusat atau cabang Arkato untuk informasi layanan, kebutuhan alat berat, dan kerja sama.'])
        <section class="head-office" aria-labelledby="head-office-title">
            <div><p class="section-label">Kantor pusat</p><h2 id="head-office-title">{{ $profile?->company_name ?? 'Rumah Gadang Office' }}</h2><address>{!! nl2br(e($profile?->address ?? 'Jl. Pinang Ranti II No. 44, Jakarta Timur 13560, Indonesia')) !!}</address></div>
            <div class="contact-links"><a href="mailto:{{ $profile?->email ?? 'uniteda@arkato.com' }}">{{ $profile?->email ?? 'uniteda@arkato.com' }}</a><a href="tel:{{ preg_replace('/[^0-9+]/', '', $profile?->phone ?? '+62 21 809 8049') }}">{{ $profile?->phone ?? '+62 21 809 8049' }}</a><a class="text-link" href="https://www.google.com/maps/search/?api=1&amp;query=Uniteda+Arkato+Pinang+Ranti+II+44" target="_blank" rel="noopener noreferrer">Cari kantor di peta <span class="visually-hidden">(tab baru)</span></a></div>
        </section>
        <section class="branch-section" aria-labelledby="branch-title">
            <div class="section-heading"><h2 id="branch-title">Kantor cabang</h2><p>Lima lokasi dalam direktori Arkato</p></div>
            @foreach (config('arkato.branches') as $branch)
                <article class="branch-row">
                    <img src="{{ asset('image/'.$branch['image']) }}" alt="Dokumentasi kantor cabang Arkato {{ $branch['name'] }}" width="500" height="340" loading="lazy">
                    <div><h3>{{ $branch['name'] }}</h3><address>{{ $branch['address'] }}</address><p>{{ $branch['phone'] }}</p></div>
                    <div>@if ($branch['manager'] !== '-')<p class="section-label">Kontak cabang pada sumber</p><p>{{ $branch['manager'] }}</p>@endif @if ($branch['email'])<a class="text-link" href="mailto:{{ $branch['email'] }}">{{ $branch['email'] }}</a>@endif</div>
                </article>
            @endforeach
        </section>
        <div class="social-links"><a href="https://www.instagram.com/unitedaarkato" target="_blank" rel="noopener noreferrer">Instagram <span class="visually-hidden">(tab baru)</span></a><a href="https://id.linkedin.com/company/pt-uniteda-arkato" target="_blank" rel="noopener noreferrer">LinkedIn <span class="visually-hidden">(tab baru)</span></a></div>
        <p class="source-note">Sumber: <a href="https://arkato.com/contact">kantor pusat</a> dan <a href="https://arkato.com/branch">direktori cabang Arkato</a>. Nama dan kontak mengikuti sumber saat pengambilan data; silakan konfirmasi melalui kantor pusat.</p>
    </div>
@endsection
