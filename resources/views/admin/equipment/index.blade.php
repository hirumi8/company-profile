@extends('layouts.admin')

@section('title', 'Armada & Layanan')

@section('content')
    <div class="admin-page-heading">
        <div><p class="admin-eyebrow">KONTEN WEBSITE</p><h1>Armada &amp; layanan</h1><p>Kelola katalog alat berat yang ditampilkan di halaman publik.</p></div>
        <div class="admin-heading-actions"><a class="admin-button admin-button-outline" href="{{ route('admin.equipment.report') }}">Unduh laporan PDF</a><a class="admin-button" href="{{ route('admin.equipment.create') }}">Tambah armada</a></div>
    </div>
    <section class="admin-panel admin-table-wrap">
        <table class="admin-table">
            <thead><tr><th>Nama armada</th><th>Kategori</th><th>Merek / tipe</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse ($equipmentItems as $equipment)
                    <tr>
                        <td><div class="admin-table-item"><img src="{{ $equipment->image_url }}" alt=""><strong>{{ $equipment->name }}</strong></div></td>
                        <td>{{ $equipment->category }}</td>
                        <td>{{ $equipment->brand }} / {{ $equipment->type }}</td>
                        <td><div class="admin-row-actions"><a href="{{ route('admin.equipment.edit', $equipment) }}">Ubah</a><form action="{{ route('admin.equipment.destroy', $equipment) }}" method="post" onsubmit="return confirm('Hapus data armada ini?')">@csrf @method('delete')<button type="submit" class="admin-text-button">Hapus</button></form></div></td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="admin-empty">Belum ada data armada.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="pagination-area">{{ $equipmentItems->links() }}</div>
    </section>
@endsection
