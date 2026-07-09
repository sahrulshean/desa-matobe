<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StuntingDesa;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class StuntingDesaController extends Controller
{
    public function index()
    {
        $stuntings = StuntingDesa::orderByDesc('tahun')
            ->latest()
            ->paginate(10);

        return view('admin.stunting-desa.index', compact('stuntings'));
    }

    public function create()
    {
        return view('admin.stunting-desa.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'dusun' => 'nullable|string|max:100',
            'tahun' => 'required|integer|min:2000|max:2100',
            'jumlah_balita_diperiksa' => 'required|integer|min:0',
            'jumlah_balita_normal' => 'required|integer|min:0',
            'jumlah_balita_berisiko' => 'required|integer|min:0',
            'jumlah_balita_stunting' => 'required|integer|min:0',
            'keterangan' => 'nullable|string',
            'status' => 'required|in:published,draft',
        ]);

        $slug = Str::slug($request->judul . '-' . $request->dusun . '-' . $request->tahun);
        $slugAsli = $slug;
        $nomor = 1;

        while (StuntingDesa::where('slug', $slug)->exists()) {
            $slug = $slugAsli . '-' . $nomor++;
        }

        StuntingDesa::create([
            'judul' => $request->judul,
            'slug' => $slug,
            'dusun' => $request->dusun,
            'tahun' => $request->tahun,
            'jumlah_balita_diperiksa' => $request->jumlah_balita_diperiksa,
            'jumlah_balita_normal' => $request->jumlah_balita_normal,
            'jumlah_balita_berisiko' => $request->jumlah_balita_berisiko,
            'jumlah_balita_stunting' => $request->jumlah_balita_stunting,
            'keterangan' => $request->keterangan,
            'status' => $request->status,
        ]);

        return redirect()
            ->route('admin.stunting-desa.index')
            ->with('success', 'Data stunting berhasil ditambahkan.');
    }

    public function edit(StuntingDesa $stuntingDesa)
    {
        return view('admin.stunting-desa.edit', compact('stuntingDesa'));
    }

    public function update(Request $request, StuntingDesa $stuntingDesa)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'dusun' => 'nullable|string|max:100',
            'tahun' => 'required|integer|min:2000|max:2100',
            'jumlah_balita_diperiksa' => 'required|integer|min:0',
            'jumlah_balita_normal' => 'required|integer|min:0',
            'jumlah_balita_berisiko' => 'required|integer|min:0',
            'jumlah_balita_stunting' => 'required|integer|min:0',
            'keterangan' => 'nullable|string',
            'status' => 'required|in:published,draft',
        ]);

        $slug = $stuntingDesa->slug;

        if (
            $stuntingDesa->judul !== $request->judul ||
            $stuntingDesa->dusun !== $request->dusun ||
            (int) $stuntingDesa->tahun !== (int) $request->tahun
        ) {
            $slug = Str::slug($request->judul . '-' . $request->dusun . '-' . $request->tahun);
            $slugAsli = $slug;
            $nomor = 1;

            while (
                StuntingDesa::where('slug', $slug)
                    ->where('id', '!=', $stuntingDesa->id)
                    ->exists()
            ) {
                $slug = $slugAsli . '-' . $nomor++;
            }
        }

        $stuntingDesa->update([
            'judul' => $request->judul,
            'slug' => $slug,
            'dusun' => $request->dusun,
            'tahun' => $request->tahun,
            'jumlah_balita_diperiksa' => $request->jumlah_balita_diperiksa,
            'jumlah_balita_normal' => $request->jumlah_balita_normal,
            'jumlah_balita_berisiko' => $request->jumlah_balita_berisiko,
            'jumlah_balita_stunting' => $request->jumlah_balita_stunting,
            'keterangan' => $request->keterangan,
            'status' => $request->status,
        ]);

        return redirect()
            ->route('admin.stunting-desa.index')
            ->with('success', 'Data stunting berhasil diperbarui.');
    }

    public function destroy(StuntingDesa $stuntingDesa)
    {
        $stuntingDesa->delete();

        return redirect()
            ->route('admin.stunting-desa.index')
            ->with('success', 'Data stunting berhasil dihapus.');
    }
}