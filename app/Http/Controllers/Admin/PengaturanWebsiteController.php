<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;

class PengaturanWebsiteController extends Controller
{
    public function index()
    {
        $settings = SiteSetting::getSettings();

        return view('admin.pengaturan.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'nama_desa' => 'required|string|max:255',
            'kecamatan' => 'nullable|string|max:255',
            'kabupaten' => 'nullable|string|max:255',
            'provinsi' => 'nullable|string|max:255',
            'alamat' => 'nullable|string',
            'email' => 'nullable|email|max:255',
            'nomor_hp' => 'nullable|string|max:50',
            'judul_hero' => 'nullable|string|max:255',
            'deskripsi_hero' => 'nullable|string',
            'link_maps' => 'nullable|string',
        ]);

        $data = [
            'nama_desa',
            'kecamatan',
            'kabupaten',
            'provinsi',
            'alamat',
            'email',
            'nomor_hp',
            'judul_hero',
            'deskripsi_hero',
            'link_maps',
        ];

        foreach ($data as $key) {
            SiteSetting::updateOrCreate(
                ['key' => $key],
                ['value' => $request->input($key)]
            );
        }

        return redirect()
            ->route('admin.pengaturan.index')
            ->with('success', 'Pengaturan website berhasil diperbarui.');
    }
}