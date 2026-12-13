@extends('layouts.app')
@section('title', 'Tambah Peralatan Lab')

@section('content')
<h3 class="mb-3">Tambah Data Peralatan Lab</h3>
<div class="card shadow-sm">
    <div class="card-body">
        <form action="{{ route('peralatan.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label class="form-label">ID Alat</label>
                <input type="text" name="kode_alat" value="{{ old('kode_alat') }}" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Gambar</label>
                <input type="file" name="gambar" class="form-control" accept="image/*">
            </div>
            <div class="mb-3">
                <label class="form-label">Nama Alat</label>
                <input type="text" name="nama_alat" value="{{ old('nama_alat') }}" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Jenis</label>
                <input type="text" name="jenis" value="{{ old('jenis') }}" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Kondisi</label>
                <input type="text" name="kondisi" value="{{ old('kondisi') }}" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Lokasi</label>
                <input type="text" name="lokasi" value="{{ old('lokasi') }}" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('peralatan.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection