@extends('layouts.admin')

@section('title', 'Profil Perusahaan')

@section('content')
    <div class="admin-page-heading">
        <div><p class="admin-eyebrow">IDENTITAS PERUSAHAAN</p><h1>Profil perusahaan</h1><p>Perbarui informasi yang ditampilkan di halaman profil publik.</p></div>
    </div>
    <form class="admin-panel admin-form admin-content-form" action="{{ route('admin.profile.update') }}" method="post">
        @csrf
        @method('put')
        <div class="admin-field-grid">
            <div class="admin-field"><label for="company_name">Nama perusahaan</label><input id="company_name" name="company_name" value="{{ old('company_name', $profile->company_name) }}" maxlength="255" required></div>
            <div class="admin-field"><label for="founded_at">Tanggal berdiri</label><input id="founded_at" name="founded_at" type="date" value="{{ old('founded_at', $profile->founded_at->format('Y-m-d')) }}" required></div>
            <div class="admin-field admin-field-full"><label for="tagline">Tagline</label><input id="tagline" name="tagline" value="{{ old('tagline', $profile->tagline) }}" maxlength="255" required></div>
            <div class="admin-field admin-field-full"><label for="description">Deskripsi singkat</label><textarea id="description" name="description" rows="4" maxlength="2000" required>{{ old('description', $profile->description) }}</textarea></div>
            <div class="admin-field admin-field-full"><label for="history">Sejarah perusahaan</label><textarea id="history" name="history" rows="7" maxlength="10000" required>{{ old('history', $profile->history) }}</textarea></div>
            <div class="admin-field admin-field-full"><label for="address">Alamat</label><textarea id="address" name="address" rows="3" maxlength="2000" required>{{ old('address', $profile->address) }}</textarea></div>
            <div class="admin-field"><label for="email">Email</label><input id="email" name="email" type="email" value="{{ old('email', $profile->email) }}" maxlength="255" required></div>
            <div class="admin-field"><label for="phone">Nomor telepon</label><input id="phone" name="phone" value="{{ old('phone', $profile->phone) }}" maxlength="40" required></div>
        </div>
        <div class="admin-form-actions"><button class="admin-button" type="submit">Simpan profil</button></div>
    </form>
@endsection
