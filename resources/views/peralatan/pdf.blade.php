<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Data Peralatan Lab</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #333; padding: 6px; text-align: left; vertical-align: middle; }
        th { background-color: #efefef; }
        h2 { margin: 0 0 4px 0; }
    </style>
</head>
<body>
    <h2>Laporan Data Peralatan Lab</h2>
    <p>Tanggal Cetak: {{ date('d-m-Y H:i') }}</p>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>ID Alat</th>
                <th>Gambar</th>
                <th>Nama Alat</th>
                <th>Jenis</th>
                <th>Kondisi</th>
                <th>Lokasi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($peralatan as $i => $item)
                @php
                    $gambarPath = ltrim((string) $item->gambar, '/');
                    $fullPath   = (!empty($gambarPath) && strtolower($gambarPath) !== 'null') ? public_path($gambarPath) : null;
                    $adaGambar  = $fullPath && \Illuminate\Support\Facades\File::exists($fullPath);
                @endphp
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $item->kode_alat }}</td>
                    <td>
                        @if($adaGambar)
                            <img src="file:///{{ str_replace('\\', '/', $fullPath) }}" width="60" alt="{{ $item->nama_alat }}">
                        @else
                            Tidak ada gambar
                        @endif
                    </td>
                    <td>{{ $item->nama_alat }}</td>
                    <td>{{ $item->jenis }}</td>
                    <td>{{ $item->kondisi }}</td>
                    <td>{{ $item->lokasi }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>