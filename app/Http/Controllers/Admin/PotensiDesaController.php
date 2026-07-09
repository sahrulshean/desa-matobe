<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PotensiDesa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class PotensiDesaController extends Controller
{
    public function index()
    {
        $potensis = PotensiDesa::latest()->paginate(10);

        return view('admin.potensi-desa.index', compact('potensis'));
    }

    public function create()
    {
        return view('admin.potensi-desa.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'nullable|string|max:100',
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => 'required|in:draft,published',
        ]);

        $namaGambar = null;

        if ($request->hasFile('gambar')) {
            $folder = public_path('uploads/potensi');

            if (!File::exists($folder)) {
                File::makeDirectory($folder, 0777, true);
            }

            $file = $request->file('gambar');
            $namaGambar = time() . '-' . Str::random(10) . '.' . $file->getClientOriginalExtension();
            $file->move($folder, $namaGambar);
        }

        PotensiDesa::create([
            'judul' => $request->judul,
            'slug' => PotensiDesa::buatSlug($request->judul),
            'kategori' => $request->kategori,
            'deskripsi' => $request->deskripsi,
            'gambar' => $namaGambar,
            'status' => $request->status,
        ]);

        return redirect()
            ->route('admin.potensi-desa.index')
            ->with('success', 'Data potensi desa berhasil ditambahkan.');
    }

    public function edit(PotensiDesa $potensiDesa)
    {
        return view('admin.potensi-desa.edit', compact('potensiDesa'));
    }

    public function update(Request $request, PotensiDesa $potensiDesa)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'nullable|string|max:100',
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => 'required|in:draft,published',
        ]);

        $namaGambar = $potensiDesa->gambar;

        if ($request->hasFile('gambar')) {
            $folder = public_path('uploads/potensi');

            if (!File::exists($folder)) {
                File::makeDirectory($folder, 0777, true);
            }

            if ($potensiDesa->gambar && File::exists(public_path('uploads/potensi/' . $potensiDesa->gambar))) {
                File::delete(public_path('uploads/potensi/' . $potensiDesa->gambar));
            }

            $file = $request->file('gambar');
            $namaGambar = time() . '-' . Str::random(10) . '.' . $file->getClientOriginalExtension();
            $file->move($folder, $namaGambar);
        }

        $potensiDesa->update([
            'judul' => $request->judul,
            'slug' => PotensiDesa::buatSlug($request->judul, $potensiDesa->id),
            'kategori' => $request->kategori,
            'deskripsi' => $request->deskripsi,
            'gambar' => $namaGambar,
            'status' => $request->status,
        ]);

        return redirect()
            ->route('admin.potensi-desa.index')
            ->with('success', 'Data potensi desa berhasil diperbarui.');
    }

    public function destroy(PotensiDesa $potensiDesa)
    {
        if ($potensiDesa->gambar && File::exists(public_path('uploads/potensi/' . $potensiDesa->gambar))) {
            File::delete(public_path('uploads/potensi/' . $potensiDesa->gambar));
        }

        $potensiDesa->delete();

        return redirect()
            ->route('admin.potensi-desa.index')
            ->with('success', 'Data potensi desa berhasil dihapus.');
    }
}