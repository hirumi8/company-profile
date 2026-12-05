@extends('layouts.admin')

@section('title', 'Berita')

@section('content')
    <div class="admin-page-heading">
        <div><p class="admin-eyebrow">KONTEN WEBSITE</p><h1>Berita</h1><p>Kelola berita dan kegiatan perusahaan.</p></div>
        <a class="admin-button" href="{{ route('admin.articles.create') }}">Tambah berita</a>
    </div>
    <section class="admin-panel admin-table-wrap">
        <table class="admin-table">
            <thead><tr><th>Berita</th><th>Kategori</th><th>Tanggal</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse ($articles as $article)
                    <tr>
                        <td><strong>{{ $article->title }}</strong><span>{{ $article->slug }}</span></td>
                        <td>{{ $article->category }}</td>
                        <td>{{ $article->published_at->translatedFormat('d M Y') }}</td>
                        <td><span class="admin-status">{{ $article->is_published ? 'Terbit' : 'Draft' }}</span></td>
                        <td><div class="admin-row-actions"><a href="{{ route('admin.articles.edit', $article) }}">Ubah</a><form action="{{ route('admin.articles.destroy', $article) }}" method="post" onsubmit="return confirm('Hapus berita ini?')">@csrf @method('delete')<button type="submit" class="admin-text-button">Hapus</button></form></div></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="admin-empty">Belum ada berita.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="pagination-area">{{ $articles->links() }}</div>
    </section>
@endsection
