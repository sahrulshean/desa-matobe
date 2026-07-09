<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dusun;
use Illuminate\Http\Request;

class DusunController extends Controller
{
    public function index()
    {
        $dusuns = Dusun::orderBy('urutan')->paginate(12);

        return view('admin.dusun.index', compact('dusuns'));
    }

    public function create()
    {
        return view('admin.dusun.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_dusun' => 'required|string|max:255',
            'kepala_dusun' => 'nullable|string|max:255',
            'jumlah_penduduk' => 'required|integer|min:0',
            'jumlah_kk' => 'required|integer|min:0',
            'laki_laki' => 'required|integer|min:0',
            'perempuan' => 'required|integer|min:0',
            'deskripsi' => 'nullable|string',
            'urutan' => 'nullable|integer|min:0',
        ]);

        Dusun::create([
            'nama_dusun' => $request->nama_dusun,
            'kepala_dusun' => $request->kepala_dusun,
            'jumlah_penduduk' => $request->jumlah_penduduk,
            'jumlah_kk' => $request->jumlah_kk,
            'laki_laki' => $request->laki_laki,
            'perempuan' => $request->perempuan,
            'deskripsi' => $request->deskripsi,
            'urutan' => $request->urutan ?? 0,
        ]);

        return redirect()
            ->route('admin.dusun.index')
            ->with('success', 'Data dusun berhasil ditambahkan.');
    }

    public function edit(Dusun $dusun)
    {
        return view('admin.dusun.edit', compact('dusun'));
    }

    public function update(Request $request, Dusun $dusun)
    {
        $request->validate([
            'nama_dusun' => 'required|string|max:255',
            'kepala_dusun' => 'nullable|string|max:255',
            'jumlah_penduduk' => 'required|integer|min:0',
            'jumlah_kk' => 'required|integer|min:0',
            'laki_laki' => 'required|integer|min:0',
            'perempuan' => 'required|integer|min:0',
            'deskripsi' => 'nullable|string',
            'urutan' => 'nullable|integer|min:0',
        ]);

        $dusun->update([
            'nama_dusun' => $request->nama_dusun,
            'kepala_dusun' => $request->kepala_dusun,
            'jumlah_penduduk' => $request->jumlah_penduduk,
            'jumlah_kk' => $request->jumlah_kk,
            'laki_laki' => $request->laki_laki,
            'perempuan' => $request->perempuan,
            'deskripsi' => $request->deskripsi,
            'urutan' => $request->urutan ?? 0,
        ]);

        return redirect()
            ->route('admin.dusun.index')
            ->with('success', 'Data dusun berhasil diperbarui.');
    }

    public function destroy(Dusun $dusun)
    {
        $dusun->delete();

        return redirect()
            ->route('admin.dusun.index')
            ->with('success', 'Data dusun berhasil dihapus.');
    }
}