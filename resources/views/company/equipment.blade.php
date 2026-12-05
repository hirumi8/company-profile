@extends('layouts.app')

@section('title', 'Armada Alat Berat | Uniteda Arkato')

@section('content')
    <div class="container company-page">
        @include('partials.page-heading', ['label' => 'Armada', 'heading' => 'Alat untuk setiap pekerjaan.', 'description' => 'Katalog alat berat Arkato untuk kebutuhan pekerjaan lapangan, dari excavator dan dump truck hingga peralatan pemadatan.'])

        <form action="{{ route('company.equipment') }}" method="get" class="equipment-filter" role="search" aria-label="Cari alat berat">
            <div>
                <label for="equipment-search">Nama atau merek alat</label>
                <input id="equipment-search" name="q" type="search" value="{{ $query }}" maxlength="80" placeholder="Contoh: Volvo EC210D" class="form-control">
            </div>
            <div>
                <label for="equipment-category">Kategori</label>
                <select id="equipment-category" name="kategori" class="form-select">
                    <option value="">Semua kategori</option>
                    @foreach ($categories as $item)
                        <option value="{{ $item }}" @selected($category === $item)>{{ $item }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="action-button">Cari armada</button>
            <a class="text-link" href="{{ route('company.equipment') }}">Reset</a>
        </form>
        @if ($errors->any())
            <p class="text-danger" role="alert">Pencarian dan kategori harus berupa teks, maksimal 80 karakter.</p>
        @endif
        <div class="catalogue-summary"><p>{{ $equipment->total() }} alat ditemukan</p><p>Data katalog Arkato · ketersediaan perlu dikonfirmasi</p></div>
        <div class="row g-4 equipment-grid">
            @forelse ($equipment as $item)
                <div class="col-md-6 col-lg-4">
                    <article class="equipment-card">
                        <img src="{{ $item['image_url'] }}" alt="{{ $item['name'] }}" width="640" height="480" loading="lazy" decoding="async">
                        <p class="section-label">{{ $item['category'] }}</p>
                        <h2>{{ $item['name'] }}</h2>
                        <dl>
                            @foreach (['brand' => 'Merek', 'type' => 'Tipe', 'power' => 'Daya mesin', 'payload' => 'Kapasitas pada sumber'] as $key => $label)
                                <div><dt>{{ $label }}</dt><dd>{{ in_array(trim($item[$key]), ['', '-']) ? 'Tidak dirinci' : $item[$key] }}</dd></div>
                            @endforeach
                        </dl>
                        <a class="text-link" href="{{ $item['source'] }}" target="_blank" rel="noopener noreferrer">Lihat sumber spesifikasi <span class="visually-hidden">{{ $item['name'] }} (tab baru)</span></a>
                    </article>
                </div>
            @empty
                <div class="col-12 empty-state"><h2>Alat belum ditemukan</h2><p>Coba nama lain atau pilih semua kategori.</p></div>
            @endforelse
        </div>
        <div class="pagination-area">{{ $equipment->links() }}</div>
        <div class="contact-band"><h2>Diskusikan kebutuhan armada.</h2><a class="action-button" href="{{ route('company.contact') }}">Hubungi Arkato @include('partials.arrow')</a></div>
        <p class="source-note">Sumber: <a href="https://arkato.com/service/heavy" target="_blank" rel="noopener noreferrer">katalog alat berat Arkato (tab baru)</a>. Kapasitas mengikuti label sumber; jumlah unit dan ketersediaan bukan informasi stok langsung.</p>
    </div>
@endsection
