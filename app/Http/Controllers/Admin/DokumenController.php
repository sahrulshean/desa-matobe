<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dokumen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DokumenController extends Controller
{
    public function index()
    {
        $dokumens = Dokumen::latest()->paginate(10);

        return view('admin.dokumen.index', compact('dokumens'));
    }

    public function create()
    {
        return view('admin.dokumen.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'nullable|string|max:100',
            'deskripsi' => 'nullable|string',
            'file' => 'required|file|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,zip,rar|max:10240',
            'status' => 'required|in:published,draft',
        ]);

        $slug = Str::slug($request->judul);
        $slugAsli = $slug;
        $nomor = 1;

        while (Dokumen::where('slug', $slug)->exists()) {
            $slug = $slugAsli . '-' . $nomor++;
        }

        $filePath = $request->file('file')->store('dokumen-desa', 'public');

        Dokumen::create([
            'judul' => $request->judul,
            'slug' => $slug,
            'kategori' => $request->kategori,
            'deskripsi' => $request->deskripsi,
            'file' => $filePath,
            'status' => $request->status,
        ]);

        return redirect()
            ->route('admin.dokumen.index')
            ->with('success', 'Dokumen berhasil ditambahkan.');
    }

    public function edit(Dokumen $dokumen)
    {
        return view('admin.dokumen.edit', compact('dokumen'));
    }

    public function update(Request $request, Dokumen $dokumen)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'nullable|string|max:100',
            'deskripsi' => 'nullable|string',
            'file' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,zip,rar|max:10240',
            'status' => 'required|in:published,draft',
        ]);

        $slug = $dokumen->slug;

        if ($dokumen->judul !== $request->judul) {
            $slug = Str::slug($request->judul);
            $slugAsli = $slug;
            $nomor = 1;

            while (
                Dokumen::where('slug', $slug)
                    ->where('id', '!=', $dokumen->id)
                    ->exists()
            ) {
                $slug = $slugAsli . '-' . $nomor++;
            }
        }

        $filePath = $dokumen->file;

        if ($request->hasFile('file')) {
            if ($dokumen->file && Storage::disk('public')->exists($dokumen->file)) {
                Storage::disk('public')->delete($dokumen->file);
            }

            $filePath = $request->file('file')->store('dokumen-desa', 'public');
        }

        $dokumen->update([
            'judul' => $request->judul,
            'slug' => $slug,
            'kategori' => $request->kategori,
            'deskripsi' => $request->deskripsi,
            'file' => $filePath,
            'status' => $request->status,
        ]);

        return redirect()
            ->route('admin.dokumen.index')
            ->with('success', 'Dokumen berhasil diperbarui.');
    }

    public function destroy(Dokumen $dokumen)
    {
        if ($dokumen->file && Storage::disk('public')->exists($dokumen->file)) {
            Storage::disk('public')->delete($dokumen->file);
        }

        $dokumen->delete();

        return redirect()
            ->route('admin.dokumen.index')
            ->with('success', 'Dokumen berhasil dihapus.');
    }
}