<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Layanan;
use Illuminate\Http\Request;

class LayananController extends Controller
{
    public function index()
    {
        $layanans = Layanan::latest()->paginate(10);

        return view('admin.layanan.index', compact('layanans'));
    }

    public function create()
    {
        return view('admin.layanan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'persyaratan' => 'nullable|string',
            'waktu_layanan' => 'nullable|string|max:255',
            'status' => 'required|in:draft,published',
        ]);

        Layanan::create([
            'judul' => $request->judul,
            'slug' => Layanan::buatSlug($request->judul),
            'deskripsi' => $request->deskripsi,
            'persyaratan' => $request->persyaratan,
            'waktu_layanan' => $request->waktu_layanan,
            'status' => $request->status,
        ]);

        return redirect()
            ->route('admin.layanan.index')
            ->with('success', 'Layanan desa berhasil ditambahkan.');
    }

    public function edit(Layanan $layanan)
    {
        return view('admin.layanan.edit', compact('layanan'));
    }

    public function update(Request $request, Layanan $layanan)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'persyaratan' => 'nullable|string',
            'waktu_layanan' => 'nullable|string|max:255',
            'status' => 'required|in:draft,published',
        ]);

        $layanan->update([
            'judul' => $request->judul,
            'slug' => Layanan::buatSlug($request->judul, $layanan->id),
            'deskripsi' => $request->deskripsi,
            'persyaratan' => $request->persyaratan,
            'waktu_layanan' => $request->waktu_layanan,
            'status' => $request->status,
        ]);

        return redirect()
            ->route('admin.layanan.index')
            ->with('success', 'Layanan desa berhasil diperbarui.');
    }

    public function destroy(Layanan $layanan)
    {
        $layanan->delete();

        return redirect()
            ->route('admin.layanan.index')
            ->with('success', 'Layanan desa berhasil dihapus.');
    }
}