@extends('layouts.admin')

@section('title', $equipment->exists ? 'Ubah Armada' : 'Tambah Armada')

@section('content')
    <div class="admin-page-heading">
        <div><p class="admin-eyebrow">KONTEN WEBSITE</p><h1>{{ $equipment->exists ? 'Ubah armada' : 'Tambah armada' }}</h1><p>Lengkapi spesifikasi dan gambar untuk katalog publik.</p></div>
        <a class="admin-button admin-button-outline" href="{{ route('admin.equipment.index') }}">Kembali</a>
    </div>
    <form class="admin-panel admin-form admin-content-form" action="{{ $equipment->exists ? route('admin.equipment.update', $equipment) : route('admin.equipment.store') }}" method="post" enctype="multipart/form-data">
        @csrf
        @if ($equipment->exists) @method('put') @endif
        <div class="admin-field-grid">
            <div class="admin-field admin-field-full"><label for="name">Nama armada / layanan</label><input id="name" name="name" value="{{ old('name', $equipment->name) }}" maxlength="255" required></div>
            <div class="admin-field"><label for="category">Kategori</label><input id="category" name="category" value="{{ old('category', $equipment->category) }}" maxlength="100" required></div>
            <div class="admin-field"><label for="brand">Merek</label><input id="brand" name="brand" value="{{ old('brand', $equipment->brand) }}" maxlength="100" required></div>
            <div class="admin-field"><label for="type">Tipe</label><input id="type" name="type" value="{{ old('type', $equipment->type) }}" maxlength="100" required></div>
            <div class="admin-field"><label for="power">Daya mesin</label><input id="power" name="power" value="{{ old('power', $equipment->power) }}" maxlength="100" required></div>
            <div class="admin-field"><label for="payload">Kapasitas</label><input id="payload" name="payload" value="{{ old('payload', $equipment->payload) }}" maxlength="100" required></div>
            <div class="admin-field"><label for="units">Jumlah unit</label><input id="units" name="units" value="{{ old('units', $equipment->units) }}" maxlength="50" required></div>
            <div class="admin-field admin-field-full"><label for="image">Gambar <span>(JPEG, PNG, atau WebP, maksimal 2 MB{{ $equipment->exists ? ', opsional saat mengubah' : '' }})</span></label><input id="image" name="image" type="file" accept=".jpg,.jpeg,.png,.webp" @required(!$equipment->exists)>@if ($equipment->image)<img class="admin-image-preview" src="{{ $equipment->image_url }}" alt="Gambar armada saat ini">@endif</div>
            <div class="admin-field admin-field-full"><label for="source">Tautan sumber <span>(opsional)</span></label><input id="source" name="source" type="url" value="{{ old('source', $equipment->source) }}" maxlength="2048" placeholder="https://"></div>
        </div>
        <div class="admin-form-actions"><button class="admin-button" type="submit">Simpan armada</button><a href="{{ route('admin.equipment.index') }}">Batal</a></div>
    </form>
@endsection
