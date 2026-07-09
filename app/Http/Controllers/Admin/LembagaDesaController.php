<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LembagaDesa;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class LembagaDesaController extends Controller
{
    public function index()
    {
        $lembagas = LembagaDesa::latest()->paginate(10);

        return view('admin.lembaga-desa.index', compact('lembagas'));
    }

    public function create()
    {
        return view('admin.lembaga-desa.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_lembaga' => 'required|string|max:255',
            'kategori' => 'nullable|string|max:100',
            'ketua' => 'nullable|string|max:255',
            'kontak' => 'nullable|string|max:50',
            'alamat' => 'nullable|string|max:255',
            'deskripsi' => 'nullable|string',
            'status' => 'required|in:published,draft',
        ]);

        $slug = Str::slug($request->nama_lembaga);
        $slugAsli = $slug;
        $nomor = 1;

        while (LembagaDesa::where('slug', $slug)->exists()) {
            $slug = $slugAsli . '-' . $nomor++;
        }

        LembagaDesa::create([
            'nama_lembaga' => $request->nama_lembaga,
            'slug' => $slug,
            'kategori' => $request->kategori,
            'ketua' => $request->ketua,
            'kontak' => $request->kontak,
            'alamat' => $request->alamat,
            'deskripsi' => $request->deskripsi,
            'status' => $request->status,
        ]);

        return redirect()
            ->route('admin.lembaga-desa.index')
            ->with('success', 'Data lembaga desa berhasil ditambahkan.');
    }

    public function edit(LembagaDesa $lembagaDesa)
    {
        return view('admin.lembaga-desa.edit', compact('lembagaDesa'));
    }

    public function update(Request $request, LembagaDesa $lembagaDesa)
    {
        $request->validate([
            'nama_lembaga' => 'required|string|max:255',
            'kategori' => 'nullable|string|max:100',
            'ketua' => 'nullable|string|max:255',
            'kontak' => 'nullable|string|max:50',
            'alamat' => 'nullable|string|max:255',
            'deskripsi' => 'nullable|string',
            'status' => 'required|in:published,draft',
        ]);

        $slug = $lembagaDesa->slug;

        if ($lembagaDesa->nama_lembaga !== $request->nama_lembaga) {
            $slug = Str::slug($request->nama_lembaga);
            $slugAsli = $slug;
            $nomor = 1;

            while (
                LembagaDesa::where('slug', $slug)
                    ->where('id', '!=', $lembagaDesa->id)
                    ->exists()
            ) {
                $slug = $slugAsli . '-' . $nomor++;
            }
        }

        $lembagaDesa->update([
            'nama_lembaga' => $request->nama_lembaga,
            'slug' => $slug,
            'kategori' => $request->kategori,
            'ketua' => $request->ketua,
            'kontak' => $request->kontak,
            'alamat' => $request->alamat,
            'deskripsi' => $request->deskripsi,
            'status' => $request->status,
        ]);

        return redirect()
            ->route('admin.lembaga-desa.index')
            ->with('success', 'Data lembaga desa berhasil diperbarui.');
    }

    public function destroy(LembagaDesa $lembagaDesa)
    {
        $lembagaDesa->delete();

        return redirect()
            ->route('admin.lembaga-desa.index')
            ->with('success', 'Data lembaga desa berhasil dihapus.');
    }
}