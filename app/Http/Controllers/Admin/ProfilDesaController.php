<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProfilDesa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class ProfilDesaController extends Controller
{
    public function index()
    {
        $profils = ProfilDesa::latest()->paginate(10);

        return view('admin.profil-desa.index', compact('profils'));
    }

    public function create()
    {
        return view('admin.profil-desa.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $namaGambar = null;

        if ($request->hasFile('gambar')) {
            $folder = public_path('uploads/profil');

            if (!File::exists($folder)) {
                File::makeDirectory($folder, 0777, true);
            }

            $file = $request->file('gambar');
            $namaGambar = time() . '-' . Str::random(10) . '.' . $file->getClientOriginalExtension();
            $file->move($folder, $namaGambar);
        }

        ProfilDesa::create([
            'judul' => $request->judul,
            'slug' => ProfilDesa::buatSlug($request->judul),
            'isi' => $request->isi,
            'gambar' => $namaGambar,
        ]);

        return redirect()
            ->route('admin.profil-desa.index')
            ->with('success', 'Profil desa berhasil ditambahkan.');
    }

    public function edit(ProfilDesa $profilDesa)
    {
        return view('admin.profil-desa.edit', compact('profilDesa'));
    }

    public function update(Request $request, ProfilDesa $profilDesa)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $namaGambar = $profilDesa->gambar;

        if ($request->hasFile('gambar')) {
            $folder = public_path('uploads/profil');

            if (!File::exists($folder)) {
                File::makeDirectory($folder, 0777, true);
            }

            if ($profilDesa->gambar && File::exists(public_path('uploads/profil/' . $profilDesa->gambar))) {
                File::delete(public_path('uploads/profil/' . $profilDesa->gambar));
            }

            $file = $request->file('gambar');
            $namaGambar = time() . '-' . Str::random(10) . '.' . $file->getClientOriginalExtension();
            $file->move($folder, $namaGambar);
        }

        $profilDesa->update([
            'judul' => $request->judul,
            'slug' => ProfilDesa::buatSlug($request->judul, $profilDesa->id),
            'isi' => $request->isi,
            'gambar' => $namaGambar,
        ]);

        return redirect()
            ->route('admin.profil-desa.index')
            ->with('success', 'Profil desa berhasil diperbarui.');
    }

    public function destroy(ProfilDesa $profilDesa)
    {
        if ($profilDesa->gambar && File::exists(public_path('uploads/profil/' . $profilDesa->gambar))) {
            File::delete(public_path('uploads/profil/' . $profilDesa->gambar));
        }

        $profilDesa->delete();

        return redirect()
            ->route('admin.profil-desa.index')
            ->with('success', 'Profil desa berhasil dihapus.');
    }
}