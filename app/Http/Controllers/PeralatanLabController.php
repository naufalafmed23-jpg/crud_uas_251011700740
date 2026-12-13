<?php

namespace App\Http\Controllers;

use App\Models\PeralatanLab;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class PeralatanLabController extends Controller
{
    public function publicIndex()
    {
        $peralatan = PeralatanLab::latest()->get();
        return view('publik.index', compact('peralatan'));
    }

    public function index()
    {
        $peralatan = PeralatanLab::latest()->get();
        return view('peralatan.index', compact('peralatan'));
    }

    public function create()
    {
        return view('peralatan.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_alat' => ['required', 'string', 'max:50', 'unique:peralatan_labs,kode_alat'],
            'gambar'    => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'nama_alat' => ['required', 'string', 'max:150'],
            'jenis'     => ['required', 'string', 'max:100'],
            'kondisi'   => ['required', 'string', 'max:100'],
            'lokasi'    => ['required', 'string', 'max:150'],
        ]);

        if ($request->hasFile('gambar')) {
            $folder = public_path('images/peralatan');
            if (!File::exists($folder)) {
                File::makeDirectory($folder, 0755, true);
            }
            $namaFile = time() . '_' . uniqid() . '.' . $request->file('gambar')->getClientOriginalExtension();
            $request->file('gambar')->move($folder, $namaFile);
            $validated['gambar'] = 'images/peralatan/' . $namaFile;
        }

        PeralatanLab::create($validated);

        return redirect()->route('peralatan.index')->with('success', 'Data peralatan lab berhasil ditambahkan.');
    }

    public function show(PeralatanLab $peralatan)
    {
        return view('peralatan.show', compact('peralatan'));
    }

    public function edit(PeralatanLab $peralatan)
    {
        return view('peralatan.edit', compact('peralatan'));
    }

    public function update(Request $request, PeralatanLab $peralatan)
    {
        $validated = $request->validate([
            'kode_alat' => ['required', 'string', 'max:50', 'unique:peralatan_labs,kode_alat,' . $peralatan->id],
            'gambar'    => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'nama_alat' => ['required', 'string', 'max:150'],
            'jenis'     => ['required', 'string', 'max:100'],
            'kondisi'   => ['required', 'string', 'max:100'],
            'lokasi'    => ['required', 'string', 'max:150'],
        ]);

        if ($request->hasFile('gambar')) {
            if (!empty($peralatan->gambar) && File::exists(public_path($peralatan->gambar))) {
                File::delete(public_path($peralatan->gambar));
            }
            $folder = public_path('images/peralatan');
            if (!File::exists($folder)) {
                File::makeDirectory($folder, 0755, true);
            }
            $namaFile = time() . '_' . uniqid() . '.' . $request->file('gambar')->getClientOriginalExtension();
            $request->file('gambar')->move($folder, $namaFile);
            $validated['gambar'] = 'images/peralatan/' . $namaFile;
        }

        $peralatan->update($validated);

        return redirect()->route('peralatan.index')->with('success', 'Data peralatan lab berhasil diperbarui.');
    }

    public function destroy(PeralatanLab $peralatan)
    {
        if (!empty($peralatan->gambar) && File::exists(public_path($peralatan->gambar))) {
            File::delete(public_path($peralatan->gambar));
        }

        $peralatan->delete();

        return redirect()->route('peralatan.index')->with('success', 'Data peralatan lab berhasil dihapus.');
    }

    public function exportPdf()
    {
        $peralatan = PeralatanLab::orderBy('kode_alat')->get();
        $pdf = Pdf::loadView('peralatan.pdf', compact('peralatan'))->setPaper('a4', 'landscape');
        return $pdf->download('laporan-peralatan-lab.pdf');
    }
}