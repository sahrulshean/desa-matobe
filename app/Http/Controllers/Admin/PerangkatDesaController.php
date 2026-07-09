<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PerangkatDesa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class PerangkatDesaController extends Controller
{
    public function index()
    {
        $perangkats = PerangkatDesa::orderBy('urutan')->paginate(10);

        return view('admin.perangkat-desa.index', compact('perangkats'));
    }

    public function create()
    {
        return view('admin.perangkat-desa.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'deskripsi' => 'nullable|string',
            'urutan' => 'nullable|integer|min:0',
        ]);

        $namaFoto = null;

        if ($request->hasFile('foto')) {
            $folder = public_path('uploads/perangkat');

            if (!File::exists($folder)) {
                File::makeDirectory($folder, 0777, true);
            }

            $file = $request->file('foto');
            $namaFoto = time() . '-' . Str::random(10) . '.' . $file->getClientOriginalExtension();
            $file->move($folder, $namaFoto);
        }

        PerangkatDesa::create([
            'nama' => $request->nama,
            'jabatan' => $request->jabatan,
            'foto' => $namaFoto,
            'deskripsi' => $request->deskripsi,
            'urutan' => $request->urutan ?? 0,
        ]);

        return redirect()
            ->route('admin.perangkat-desa.index')
            ->with('success', 'Data perangkat desa berhasil ditambahkan.');
    }

    public function edit(PerangkatDesa $perangkatDesa)
    {
        return view('admin.perangkat-desa.edit', compact('perangkatDesa'));
    }

    public function update(Request $request, PerangkatDesa $perangkatDesa)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'deskripsi' => 'nullable|string',
            'urutan' => 'nullable|integer|min:0',
        ]);

        $namaFoto = $perangkatDesa->foto;

        if ($request->hasFile('foto')) {
            $folder = public_path('uploads/perangkat');

            if (!File::exists($folder)) {
                File::makeDirectory($folder, 0777, true);
            }

            if ($perangkatDesa->foto && File::exists(public_path('uploads/perangkat/' . $perangkatDesa->foto))) {
                File::delete(public_path('uploads/perangkat/' . $perangkatDesa->foto));
            }

            $file = $request->file('foto');
            $namaFoto = time() . '-' . Str::random(10) . '.' . $file->getClientOriginalExtension();
            $file->move($folder, $namaFoto);
        }

        $perangkatDesa->update([
            'nama' => $request->nama,
            'jabatan' => $request->jabatan,
            'foto' => $namaFoto,
            'deskripsi' => $request->deskripsi,
            'urutan' => $request->urutan ?? 0,
        ]);

        return redirect()
            ->route('admin.perangkat-desa.index')
            ->with('success', 'Data perangkat desa berhasil diperbarui.');
    }

    public function destroy(PerangkatDesa $perangkatDesa)
    {
        if ($perangkatDesa->foto && File::exists(public_path('uploads/perangkat/' . $perangkatDesa->foto))) {
            File::delete(public_path('uploads/perangkat/' . $perangkatDesa->foto));
        }

        $perangkatDesa->delete();

        return redirect()
            ->route('admin.perangkat-desa.index')
            ->with('success', 'Data perangkat desa berhasil dihapus.');
    }
}