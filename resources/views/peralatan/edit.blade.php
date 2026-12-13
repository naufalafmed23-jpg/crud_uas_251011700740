@extends('layouts.app')
@section('title', 'Edit Peralatan Lab')

@section('content')
@php
    use Illuminate\Support\Facades\File;
    $gambarPath = ltrim((string) $peralatan->gambar, '/');
    $adaGambar  = !empty($gambarPath) && strtolower($gambarPath) !== 'null' && File::exists(public_path($gambarPath));
@endphp

<h3 class="mb-3">Edit Data Peralatan Lab</h3>
<div class="card shadow-sm">
    <div class="card-body">
        <form action="{{ route('peralatan.update', $peralatan) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label">ID Alat</label>
                <input type="text" name="kode_alat" value="{{ old('kode_alat', $peralatan->kode_alat) }}" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Gambar</label>
                @if($adaGambar)
                    <div class="mb-2">
                        <img src="{{ asset($gambarPath) }}" width="90" class="img-thumbnail" alt="{{ $peralatan->nama_alat }}">
                    </div>
                @endif
                <input type="file" name="gambar" class="form-control" accept="image/*">
            </div>
            <div class="mb-3">
                <label class="form-label">Nama Alat</label>
                <input type="text" name="nama_alat" value="{{ old('nama_alat', $peralatan->nama_alat) }}" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Jenis</label>
                <input type="text" name="jenis" value="{{ old('jenis', $peralatan->jenis) }}" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Kondisi</label>
                <input type="text" name="kondisi" value="{{ old('kondisi', $peralatan->kondisi) }}" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Lokasi</label>
                <input type="text" name="lokasi" value="{{ old('lokasi', $peralatan->lokasi) }}" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('peralatan.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection