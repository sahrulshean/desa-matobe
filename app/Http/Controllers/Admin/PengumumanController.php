<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengumuman;
use Illuminate\Http\Request;

class PengumumanController extends Controller
{
    public function index()
    {
        $pengumumans = Pengumuman::latest()->paginate(10);

        return view('admin.pengumuman.index', compact('pengumumans'));
    }

    public function create()
    {
        return view('admin.pengumuman.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'nullable|string',
            'status' => 'required|in:draft,published',
            'tanggal_publish' => 'nullable|date',
        ]);

        Pengumuman::create([
            'judul' => $request->judul,
            'slug' => Pengumuman::buatSlug($request->judul),
            'isi' => $request->isi,
            'status' => $request->status,
            'tanggal_publish' => $request->tanggal_publish ?: now(),
        ]);

        return redirect()
            ->route('admin.pengumuman.index')
            ->with('success', 'Pengumuman berhasil ditambahkan.');
    }

    public function edit(Pengumuman $pengumuman)
    {
        return view('admin.pengumuman.edit', compact('pengumuman'));
    }

    public function update(Request $request, Pengumuman $pengumuman)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'nullable|string',
            'status' => 'required|in:draft,published',
            'tanggal_publish' => 'nullable|date',
        ]);

        $pengumuman->update([
            'judul' => $request->judul,
            'slug' => Pengumuman::buatSlug($request->judul, $pengumuman->id),
            'isi' => $request->isi,
            'status' => $request->status,
            'tanggal_publish' => $request->tanggal_publish ?: now(),
        ]);

        return redirect()
            ->route('admin.pengumuman.index')
            ->with('success', 'Pengumuman berhasil diperbarui.');
    }

    public function destroy(Pengumuman $pengumuman)
    {
        $pengumuman->delete();

        return redirect()
            ->route('admin.pengumuman.index')
            ->with('success', 'Pengumuman berhasil dihapus.');
    }
}