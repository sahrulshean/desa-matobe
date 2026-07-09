<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StatistikPenduduk;
use Illuminate\Http\Request;

class StatistikPendudukController extends Controller
{
    public function index()
    {
        $statistiks = StatistikPenduduk::orderByDesc('tahun')
            ->latest()
            ->paginate(10);

        return view('admin.statistik-penduduk.index', compact('statistiks'));
    }

    public function create()
    {
        return view('admin.statistik-penduduk.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'tahun' => 'required|integer|min:2000|max:2100',
            'jumlah_penduduk' => 'required|integer|min:0',
            'jumlah_kk' => 'required|integer|min:0',
            'laki_laki' => 'required|integer|min:0',
            'perempuan' => 'required|integer|min:0',
            'usia_0_17' => 'required|integer|min:0',
            'usia_18_55' => 'required|integer|min:0',
            'usia_56_keatas' => 'required|integer|min:0',
            'keterangan' => 'nullable|string',
        ]);

        StatistikPenduduk::create([
            'tahun' => $request->tahun,
            'kategori' => 'Kependudukan',
            'label' => 'Jumlah Penduduk',
            'jumlah' => $request->jumlah_penduduk,
            'jumlah_penduduk' => $request->jumlah_penduduk,
            'jumlah_kk' => $request->jumlah_kk,
            'laki_laki' => $request->laki_laki,
            'perempuan' => $request->perempuan,
            'usia_0_17' => $request->usia_0_17,
            'usia_18_55' => $request->usia_18_55,
            'usia_56_keatas' => $request->usia_56_keatas,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()
            ->route('admin.statistik-penduduk.index')
            ->with('success', 'Data statistik penduduk berhasil ditambahkan.');
    }

    public function edit(StatistikPenduduk $statistikPenduduk)
    {
        return view('admin.statistik-penduduk.edit', compact('statistikPenduduk'));
    }

    public function update(Request $request, StatistikPenduduk $statistikPenduduk)
    {
        $request->validate([
            'tahun' => 'required|integer|min:2000|max:2100',
            'jumlah_penduduk' => 'required|integer|min:0',
            'jumlah_kk' => 'required|integer|min:0',
            'laki_laki' => 'required|integer|min:0',
            'perempuan' => 'required|integer|min:0',
            'usia_0_17' => 'required|integer|min:0',
            'usia_18_55' => 'required|integer|min:0',
            'usia_56_keatas' => 'required|integer|min:0',
            'keterangan' => 'nullable|string',
        ]);

        $statistikPenduduk->update([
            'tahun' => $request->tahun,
            'kategori' => 'Kependudukan',
            'label' => 'Jumlah Penduduk',
            'jumlah' => $request->jumlah_penduduk,
            'jumlah_penduduk' => $request->jumlah_penduduk,
            'jumlah_kk' => $request->jumlah_kk,
            'laki_laki' => $request->laki_laki,
            'perempuan' => $request->perempuan,
            'usia_0_17' => $request->usia_0_17,
            'usia_18_55' => $request->usia_18_55,
            'usia_56_keatas' => $request->usia_56_keatas,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()
            ->route('admin.statistik-penduduk.index')
            ->with('success', 'Data statistik penduduk berhasil diperbarui.');
    }

    public function destroy(StatistikPenduduk $statistikPenduduk)
    {
        $statistikPenduduk->delete();

        return redirect()
            ->route('admin.statistik-penduduk.index')
            ->with('success', 'Data statistik penduduk berhasil dihapus.');
    }
}