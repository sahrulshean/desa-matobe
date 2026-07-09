<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Apbdesa;
use Illuminate\Http\Request;

class ApbdesaController extends Controller
{
    public function index()
    {
        $apbdesas = Apbdesa::orderByDesc('tahun')
            ->latest()
            ->paginate(10);

        return view('admin.apbdesa.index', compact('apbdesas'));
    }

    public function create()
    {
        return view('admin.apbdesa.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'tahun' => 'required|integer|min:2000|max:2100',
            'jenis' => 'required|string|max:100',
            'uraian' => 'required|string|max:255',
            'anggaran' => 'required|numeric|min:0',
            'realisasi' => 'required|numeric|min:0',
            'keterangan' => 'nullable|string',
        ]);

        Apbdesa::create([
            'tahun' => $request->tahun,
            'jenis' => $request->jenis,
            'kategori' => $request->jenis,
            'uraian' => $request->uraian,
            'anggaran' => $request->anggaran,
            'realisasi' => $request->realisasi,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()
            ->route('admin.apbdesa.index')
            ->with('success', 'Data APBDesa berhasil ditambahkan.');
    }

    public function edit(Apbdesa $apbdesa)
    {
        return view('admin.apbdesa.edit', compact('apbdesa'));
    }

    public function update(Request $request, Apbdesa $apbdesa)
    {
        $request->validate([
            'tahun' => 'required|integer|min:2000|max:2100',
            'jenis' => 'required|string|max:100',
            'uraian' => 'required|string|max:255',
            'anggaran' => 'required|numeric|min:0',
            'realisasi' => 'required|numeric|min:0',
            'keterangan' => 'nullable|string',
        ]);

        $apbdesa->update([
            'tahun' => $request->tahun,
            'jenis' => $request->jenis,
            'kategori' => $request->jenis,
            'uraian' => $request->uraian,
            'anggaran' => $request->anggaran,
            'realisasi' => $request->realisasi,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()
            ->route('admin.apbdesa.index')
            ->with('success', 'Data APBDesa berhasil diperbarui.');
    }

    public function destroy(Apbdesa $apbdesa)
    {
        $apbdesa->delete();

        return redirect()
            ->route('admin.apbdesa.index')
            ->with('success', 'Data APBDesa berhasil dihapus.');
    }
}