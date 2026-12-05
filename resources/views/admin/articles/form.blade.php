@extends('layouts.admin')

@section('title', $article->exists ? 'Ubah Berita' : 'Tambah Berita')

@section('content')
    <div class="admin-page-heading">
        <div><p class="admin-eyebrow">KONTEN WEBSITE</p><h1>{{ $article->exists ? 'Ubah berita' : 'Tambah berita' }}</h1><p>Isi informasi berita di bawah ini.</p></div>
        <a class="admin-button admin-button-outline" href="{{ route('admin.articles.index') }}">Kembali</a>
    </div>
    <form class="admin-panel admin-form admin-content-form" action="{{ $article->exists ? route('admin.articles.update', $article) : route('admin.articles.store') }}" method="post" enctype="multipart/form-data">
        @csrf
        @if ($article->exists) @method('put') @endif
        <div class="admin-field-grid">
            <div class="admin-field admin-field-full"><label for="title">Judul berita</label><input id="title" name="title" value="{{ old('title', $article->title) }}" maxlength="255" required></div>
            <div class="admin-field"><label for="category">Kategori</label><input id="category" name="category" value="{{ old('category', $article->category) }}" maxlength="100" required></div>
            <div class="admin-field"><label for="published_at">Tanggal terbit</label><input id="published_at" name="published_at" type="date" value="{{ old('published_at', $article->published_at?->format('Y-m-d') ?? now()->format('Y-m-d')) }}" required></div>
            <div class="admin-field admin-field-full"><label for="excerpt">Ringkasan</label><textarea id="excerpt" name="excerpt" rows="3" maxlength="1000" required>{{ old('excerpt', $article->excerpt) }}</textarea></div>
            <div class="admin-field admin-field-full"><label for="content">Isi berita</label><textarea id="content" name="content" rows="8" maxlength="50000" required>{{ old('content', $article->content) }}</textarea></div>
            <div class="admin-field admin-field-full"><label for="image">Gambar <span>(JPEG, PNG, atau WebP, maksimal 2 MB{{ $article->exists ? ', opsional saat mengubah' : '' }})</span></label><input id="image" name="image" type="file" accept=".jpg,.jpeg,.png,.webp" @required(!$article->exists)>@if ($article->image)<img class="admin-image-preview" src="{{ $article->image_url }}" alt="Gambar berita saat ini">@endif</div>
            <div class="admin-field admin-field-full"><label for="source">Tautan sumber <span>(opsional)</span></label><input id="source" name="source" type="url" value="{{ old('source', $article->source) }}" maxlength="2048" placeholder="https://"></div>
            <label class="admin-checkbox"><input type="hidden" name="is_published" value="0"><input type="checkbox" name="is_published" value="1" @checked((bool) old('is_published', $article->exists ? $article->is_published : true))> Terbitkan berita</label>
        </div>
        <div class="admin-form-actions"><button class="admin-button" type="submit">Simpan berita</button><a href="{{ route('admin.articles.index') }}">Batal</a></div>
    </form>
@endsection
