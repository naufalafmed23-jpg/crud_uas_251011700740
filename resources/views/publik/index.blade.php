@extends('layouts.app')
@section('title', 'Katalog Peralatan Lab')

@section('content')
@php
    use Illuminate\Support\Facades\File;

    $totalAlat   = $peralatan->count();
    $totalBaik   = $peralatan->filter(fn($i) => str_contains(strtolower((string) $i->kondisi), 'baik'))->count();
    $totalLokasi = $peralatan->pluck('lokasi')->filter()->unique()->count();
@endphp

<div class="hero-lab p-4 p-md-5 mb-4 shadow-sm">
    <div class="row align-items-center g-4">
        <div class="col-lg-8">
            <span class="badge bg-info text-dark mb-2">Katalog Publik Laboratorium</span>
            <h1 class="h2 fw-bold mb-2">Daftar Peralatan Laboratorium</h1>
            <p class="mb-0 text-light opacity-75">
                Informasi inventaris peralatan lab mencakup ID alat, jenis, kondisi terkini, serta lokasi penyimpanan.
            </p>
        </div>
        <div class="col-lg-4 text-lg-end">
            @auth
                <a href="{{ route('peralatan.create') }}" class="btn btn-warning fw-semibold">
                    + Tambah Peralatan
                </a>
            @else
                <a href="{{ route('login') }}" class="btn btn-light fw-semibold">
                    Login Petugas Lab
                </a>
            @endauth
        </div>
    </div>

    <div class="row g-3 mt-3 pt-3 border-top border-light border-opacity-25">
        <div class="col-4">
            <div class="fs-4 fw-bold">{{ $totalAlat }}</div>
            <div class="small text-light opacity-75">Total Alat</div>
        </div>
        <div class="col-4">
            <div class="fs-4 fw-bold">{{ $totalBaik }}</div>
            <div class="small text-light opacity-75">Kondisi Baik</div>
        </div>
        <div class="col-4">
            <div class="fs-4 fw-bold">{{ $totalLokasi }}</div>
            <div class="small text-light opacity-75">Lokasi Lab</div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4" style="border-radius: 12px;">
    <div class="card-body py-3">
        <div class="row g-2 align-items-center">
            <div class="col-md-8">
                <input type="text" id="cariAlat" class="form-control" placeholder="Cari berdasarkan ID Alat, Nama Alat, Jenis, atau Lokasi...">
            </div>
            <div class="col-md-4">
                <select id="filterKondisi" class="form-select">
                    <option value="">Semua Kondisi</option>
                    <option value="baik">Baik</option>
                    <option value="rusak">Rusak</option>
                    <option value="kalibrasi">Kalibrasi</option>
                </select>
            </div>
        </div>
    </div>
</div>

<div class="row g-4" id="daftarKartuLab">
    @forelse($peralatan as $item)
        @php
            $kondisiLower = strtolower((string) $item->kondisi);
            $badgeClass = str_contains($kondisiLower, 'baik')
                ? 'bg-success'
                : (str_contains($kondisiLower, 'rusak') ? 'bg-danger' : 'bg-warning text-dark');
            $searchText = strtolower(
                ($item->kode_alat ?? '') . ' ' .
                ($item->nama_alat ?? '') . ' ' .
                ($item->jenis ?? '') . ' ' .
                ($item->lokasi ?? '') . ' ' .
                ($item->kondisi ?? '')
            );
            $gambarPath = ltrim((string) $item->gambar, '/');
            $adaGambar  = !empty($gambarPath) && strtolower($gambarPath) !== 'null' && File::exists(public_path($gambarPath));
        @endphp
        <div class="col-md-6 col-lg-4 item-kartu" data-search="{{ $searchText }}" data-kondisi="{{ $kondisiLower }}">
            <div class="card lab-card h-100 shadow-sm">
                <div class="lab-img-wrap">
                    @if($adaGambar)
                        <img src="{{ asset($gambarPath) }}" alt="{{ $item->nama_alat }}">
                    @else
                        <div class="d-flex h-100 w-100 align-items-center justify-content-center text-secondary fw-medium">
                            Tidak ada gambar
                        </div>
                    @endif
                </div>
                <div class="card-body d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="badge bg-dark">{{ $item->kode_alat }}</span>
                        <span class="badge {{ $badgeClass }}">{{ $item->kondisi }}</span>
                    </div>
                    <h5 class="card-title fw-bold mb-3">{{ $item->nama_alat }}</h5>
                    <div class="mt-auto small text-secondary">
                        <div class="mb-1"><strong class="text-dark">Jenis:</strong> {{ $item->jenis }}</div>
                        <div><strong class="text-dark">Lokasi:</strong> {{ $item->lokasi }}</div>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card border-0 shadow-sm text-center py-5" style="border-radius: 14px;">
                <div class="card-body">
                    <h5 class="fw-bold mb-2">Belum ada data peralatan lab</h5>
                    <p class="text-muted mb-3">Silakan masuk ke menu <strong>Kelola Data (CRUD)</strong> untuk menambahkan data peralatan pertama.</p>
                    @auth
                        <a href="{{ route('peralatan.create') }}" class="btn btn-primary">+ Tambah Data Sekarang</a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-primary">Login untuk Input Data</a>
                    @endauth
                </div>
            </div>
        </div>
    @endforelse
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function () {
        function saringKartu() {
            const keyword = $('#cariAlat').val().toLowerCase().trim();
            const kondisi = $('#filterKondisi').val().toLowerCase().trim();

            $('.item-kartu').each(function () {
                const teks = String($(this).data('search') || '');
                const status = String($(this).data('kondisi') || '');
                const cocokTeks = keyword === '' || teks.includes(keyword);
                const cocokKondisi = kondisi === '' || status.includes(kondisi);

                $(this).toggle(cocokTeks && cocokKondisi);
            });
        }

        $('#cariAlat').on('keyup input', saringKartu);
        $('#filterKondisi').on('change', saringKartu);
    });
</script>
@endpush