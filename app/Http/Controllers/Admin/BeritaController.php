<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class BeritaController extends Controller
{
    public function index()
    {
        $beritas = Berita::latest()->paginate(10);

        return view('admin.berita.index', compact('beritas'));
    }

    public function create()
    {
        return view('admin.berita.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'ringkasan' => 'nullable|string',
            'isi' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'penulis' => 'nullable|string|max:100',
            'status' => 'required|in:draft,published',
            'tanggal_publish' => 'nullable|date',
        ]);

        $namaGambar = null;

        if ($request->hasFile('gambar')) {
            $folder = public_path('uploads/berita');

            if (!File::exists($folder)) {
                File::makeDirectory($folder, 0777, true);
            }

            $file = $request->file('gambar');
            $namaGambar = time() . '-' . Str::random(10) . '.' . $file->getClientOriginalExtension();
            $file->move($folder, $namaGambar);
        }

        Berita::create([
            'judul' => $request->judul,
            'slug' => Berita::buatSlug($request->judul),
            'ringkasan' => $request->ringkasan,
            'isi' => $request->isi,
            'gambar' => $namaGambar,
            'penulis' => $request->penulis ?: 'Admin Desa',
            'status' => $request->status,
            'views' => 0,
            'tanggal_publish' => $request->tanggal_publish ?: now(),
        ]);

        return redirect()
            ->route('admin.berita.index')
            ->with('success', 'Berita berhasil ditambahkan.');
    }

    public function edit(Berita $berita)
    {
        return view('admin.berita.edit', compact('berita'));
    }

    public function update(Request $request, Berita $berita)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'ringkasan' => 'nullable|string',
            'isi' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'penulis' => 'nullable|string|max:100',
            'status' => 'required|in:draft,published',
            'tanggal_publish' => 'nullable|date',
        ]);

        $namaGambar = $berita->gambar;

        if ($request->hasFile('gambar')) {
            $folder = public_path('uploads/berita');

            if (!File::exists($folder)) {
                File::makeDirectory($folder, 0777, true);
            }

            if ($berita->gambar && File::exists(public_path('uploads/berita/' . $berita->gambar))) {
                File::delete(public_path('uploads/berita/' . $berita->gambar));
            }

            $file = $request->file('gambar');
            $namaGambar = time() . '-' . Str::random(10) . '.' . $file->getClientOriginalExtension();
            $file->move($folder, $namaGambar);
        }

        $berita->update([
            'judul' => $request->judul,
            'slug' => Berita::buatSlug($request->judul, $berita->id),
            'ringkasan' => $request->ringkasan,
            'isi' => $request->isi,
            'gambar' => $namaGambar,
            'penulis' => $request->penulis ?: 'Admin Desa',
            'status' => $request->status,
            'tanggal_publish' => $request->tanggal_publish ?: now(),
        ]);

        return redirect()
            ->route('admin.berita.index')
            ->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy(Berita $berita)
    {
        if ($berita->gambar && File::exists(public_path('uploads/berita/' . $berita->gambar))) {
            File::delete(public_path('uploads/berita/' . $berita->gambar));
        }

        $berita->delete();

        return redirect()
            ->route('admin.berita.index')
            ->with('success', 'Berita berhasil dihapus.');
    }
}