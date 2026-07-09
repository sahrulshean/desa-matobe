<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PembangunanDesa;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PembangunanDesaController extends Controller
{
    public function index()
    {
        $pembangunans = PembangunanDesa::orderByDesc('tahun')
            ->latest()
            ->paginate(10);

        return view('admin.pembangunan-desa.index', compact('pembangunans'));
    }

    public function create()
    {
        return view('admin.pembangunan-desa.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kegiatan' => 'required|string|max:255',
            'lokasi' => 'nullable|string|max:255',
            'sumber_dana' => 'nullable|string|max:100',
            'tahun' => 'required|integer|min:2000|max:2100',
            'nilai_anggaran' => 'required|numeric|min:0',
            'nilai_realisasi' => 'required|numeric|min:0',
            'progres' => 'required|integer|min:0|max:100',
            'status_pembangunan' => 'required|in:perencanaan,berjalan,selesai,tertunda',
            'deskripsi' => 'nullable|string',
            'status' => 'required|in:published,draft',
        ]);

        $slug = Str::slug($request->nama_kegiatan . '-' . $request->tahun);
        $slugAsli = $slug;
        $nomor = 1;

        while (PembangunanDesa::where('slug', $slug)->exists()) {
            $slug = $slugAsli . '-' . $nomor++;
        }

        PembangunanDesa::create([
            'nama_kegiatan' => $request->nama_kegiatan,
            'slug' => $slug,
            'lokasi' => $request->lokasi,
            'sumber_dana' => $request->sumber_dana,
            'tahun' => $request->tahun,
            'nilai_anggaran' => $request->nilai_anggaran,
            'nilai_realisasi' => $request->nilai_realisasi,
            'progres' => $request->progres,
            'status_pembangunan' => $request->status_pembangunan,
            'deskripsi' => $request->deskripsi,
            'status' => $request->status,
        ]);

        return redirect()
            ->route('admin.pembangunan-desa.index')
            ->with('success', 'Data pembangunan berhasil ditambahkan.');
    }

    public function edit(PembangunanDesa $pembangunanDesa)
    {
        return view('admin.pembangunan-desa.edit', compact('pembangunanDesa'));
    }

    public function update(Request $request, PembangunanDesa $pembangunanDesa)
    {
        $request->validate([
            'nama_kegiatan' => 'required|string|max:255',
            'lokasi' => 'nullable|string|max:255',
            'sumber_dana' => 'nullable|string|max:100',
            'tahun' => 'required|integer|min:2000|max:2100',
            'nilai_anggaran' => 'required|numeric|min:0',
            'nilai_realisasi' => 'required|numeric|min:0',
            'progres' => 'required|integer|min:0|max:100',
            'status_pembangunan' => 'required|in:perencanaan,berjalan,selesai,tertunda',
            'deskripsi' => 'nullable|string',
            'status' => 'required|in:published,draft',
        ]);

        $slug = $pembangunanDesa->slug;

        if (
            $pembangunanDesa->nama_kegiatan !== $request->nama_kegiatan ||
            (int) $pembangunanDesa->tahun !== (int) $request->tahun
        ) {
            $slug = Str::slug($request->nama_kegiatan . '-' . $request->tahun);
            $slugAsli = $slug;
            $nomor = 1;

            while (
                PembangunanDesa::where('slug', $slug)
                    ->where('id', '!=', $pembangunanDesa->id)
                    ->exists()
            ) {
                $slug = $slugAsli . '-' . $nomor++;
            }
        }

        $pembangunanDesa->update([
            'nama_kegiatan' => $request->nama_kegiatan,
            'slug' => $slug,
            'lokasi' => $request->lokasi,
            'sumber_dana' => $request->sumber_dana,
            'tahun' => $request->tahun,
            'nilai_anggaran' => $request->nilai_anggaran,
            'nilai_realisasi' => $request->nilai_realisasi,
            'progres' => $request->progres,
            'status_pembangunan' => $request->status_pembangunan,
            'deskripsi' => $request->deskripsi,
            'status' => $request->status,
        ]);

        return redirect()
            ->route('admin.pembangunan-desa.index')
            ->with('success', 'Data pembangunan berhasil diperbarui.');
    }

    public function destroy(PembangunanDesa $pembangunanDesa)
    {
        $pembangunanDesa->delete();

        return redirect()
            ->route('admin.pembangunan-desa.index')
            ->with('success', 'Data pembangunan berhasil dihapus.');
    }
}