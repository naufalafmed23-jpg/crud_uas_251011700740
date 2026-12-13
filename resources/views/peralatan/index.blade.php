@extends('layouts.app')
@section('title', 'Kelola Peralatan Lab')

@section('content')
@php
    use Illuminate\Support\Facades\File;
@endphp

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Kelola Data Peralatan Lab</h3>
    <div class="d-flex gap-2">
        <a href="{{ route('peralatan.pdf') }}" class="btn btn-danger">Export PDF</a>
        <a href="{{ route('peralatan.create') }}" class="btn btn-success">+ Tambah Data</a>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <table id="tabelPeralatan" class="table table-bordered table-striped align-middle">
            <thead>
                <tr>
                    <th>ID Alat</th>
                    <th>Gambar</th>
                    <th>Nama Alat</th>
                    <th>Jenis</th>
                    <th>Kondisi</th>
                    <th>Lokasi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($peralatan as $item)
                    @php
                        $gambarPath = ltrim((string) $item->gambar, '/');
                        $adaGambar  = !empty($gambarPath) && strtolower($gambarPath) !== 'null' && File::exists(public_path($gambarPath));
                    @endphp
                    <tr>
                        <td>{{ $item->kode_alat }}</td>
                        <td>
                            @if($adaGambar)
                                <img src="{{ asset($gambarPath) }}" width="75" class="img-thumbnail" alt="{{ $item->nama_alat }}">
                            @else
                                <span class="text-muted small">Tidak ada gambar</span>
                            @endif
                        </td>
                        <td>{{ $item->nama_alat }}</td>
                        <td>{{ $item->jenis }}</td>
                        <td>{{ $item->kondisi }}</td>
                        <td>{{ $item->lokasi }}</td>
                        <td class="text-nowrap">
                            <a href="{{ route('peralatan.edit', $item) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ route('peralatan.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function () {
        $('#tabelPeralatan').DataTable();
    });
</script>
@endpush