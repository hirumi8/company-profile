<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Armada Uniteda Arkato</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #20251f; font-size: 10px; }
        h1 { font-size: 20px; margin: 0 0 5px; }
        p { color: #62675e; margin: 0 0 18px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #d8dcd4; padding: 7px; text-align: left; }
        th { background: #f3f4f0; }
    </style>
</head>
<body>
    <h1>Laporan Armada &amp; Layanan</h1>
    <p>Uniteda Arkato · Dicetak {{ now()->translatedFormat('d F Y, H:i') }}</p>
    <table>
        <thead><tr><th>No.</th><th>Nama</th><th>Kategori</th><th>Merek / Tipe</th><th>Daya</th><th>Kapasitas</th><th>Jumlah</th></tr></thead>
        <tbody>
            @foreach ($equipmentItems as $equipment)
                <tr><td>{{ $loop->iteration }}</td><td>{{ $equipment->name }}</td><td>{{ $equipment->category }}</td><td>{{ $equipment->brand }} / {{ $equipment->type }}</td><td>{{ $equipment->power }}</td><td>{{ $equipment->payload }}</td><td>{{ $equipment->units }}</td></tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
