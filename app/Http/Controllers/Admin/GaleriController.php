<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Galeri;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class GaleriController extends Controller
{
    public function index()
    {
        $galeris = Galeri::latest()->paginate(10);

        return view('admin.galeri.index', compact('galeris'));
    }

    public function create()
    {
        return view('admin.galeri.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'nullable|string|max:100',
            'deskripsi' => 'nullable|string',
            'gambar' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'tanggal_kegiatan' => 'nullable|date',
        ]);

        $namaGambar = null;

        if ($request->hasFile('gambar')) {
            $folder = public_path('uploads/galeri');

            if (!File::exists($folder)) {
                File::makeDirectory($folder, 0777, true);
            }

            $file = $request->file('gambar');
            $namaGambar = time() . '-' . Str::random(10) . '.' . $file->getClientOriginalExtension();
            $file->move($folder, $namaGambar);
        }

        Galeri::create([
            'judul' => $request->judul,
            'kategori' => $request->kategori,
            'deskripsi' => $request->deskripsi,
            'gambar' => $namaGambar,
            'tanggal_kegiatan' => $request->tanggal_kegiatan,
        ]);

        return redirect()
            ->route('admin.galeri.index')
            ->with('success', 'Galeri berhasil ditambahkan.');
    }

    public function edit(Galeri $galeri)
    {
        return view('admin.galeri.edit', compact('galeri'));
    }

    public function update(Request $request, Galeri $galeri)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'nullable|string|max:100',
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'tanggal_kegiatan' => 'nullable|date',
        ]);

        $namaGambar = $galeri->gambar;

        if ($request->hasFile('gambar')) {
            $folder = public_path('uploads/galeri');

            if (!File::exists($folder)) {
                File::makeDirectory($folder, 0777, true);
            }

            if ($galeri->gambar && File::exists(public_path('uploads/galeri/' . $galeri->gambar))) {
                File::delete(public_path('uploads/galeri/' . $galeri->gambar));
            }

            $file = $request->file('gambar');
            $namaGambar = time() . '-' . Str::random(10) . '.' . $file->getClientOriginalExtension();
            $file->move($folder, $namaGambar);
        }

        $galeri->update([
            'judul' => $request->judul,
            'kategori' => $request->kategori,
            'deskripsi' => $request->deskripsi,
            'gambar' => $namaGambar,
            'tanggal_kegiatan' => $request->tanggal_kegiatan,
        ]);

        return redirect()
            ->route('admin.galeri.index')
            ->with('success', 'Galeri berhasil diperbarui.');
    }

    public function destroy(Galeri $galeri)
    {
        if ($galeri->gambar && File::exists(public_path('uploads/galeri/' . $galeri->gambar))) {
            File::delete(public_path('uploads/galeri/' . $galeri->gambar));
        }

        $galeri->delete();

        return redirect()
            ->route('admin.galeri.index')
            ->with('success', 'Galeri berhasil dihapus.');
    }
}