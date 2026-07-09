<?php

use App\Http\Controllers\Admin\AgendaController;
use App\Http\Controllers\Admin\ApbdesaController;
use App\Http\Controllers\Admin\BansosDesaController;
use App\Http\Controllers\Admin\BeritaController;
use App\Http\Controllers\Admin\DokumenController;
use App\Http\Controllers\Admin\DusunController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\GaleriController;
use App\Http\Controllers\Admin\LayananController;
use App\Http\Controllers\Admin\LembagaDesaController;
use App\Http\Controllers\Admin\PembangunanDesaController;
use App\Http\Controllers\Admin\PengaduanController;
use App\Http\Controllers\Admin\PengaturanWebsiteController;
use App\Http\Controllers\Admin\PengumumanController;
use App\Http\Controllers\Admin\PerangkatDesaController;
use App\Http\Controllers\Admin\PotensiDesaController;
use App\Http\Controllers\Admin\ProfilDesaController;
use App\Http\Controllers\Admin\StatistikPendudukController;
use App\Http\Controllers\Admin\StuntingDesaController;
use App\Http\Controllers\Auth\AdminLoginController;
use App\Models\Agenda;
use App\Models\Apbdesa;
use App\Models\BansosDesa;
use App\Models\Berita;
use App\Models\Dokumen;
use App\Models\Dusun;
use App\Models\Faq;
use App\Models\Galeri;
use App\Models\Layanan;
use App\Models\LembagaDesa;
use App\Models\PembangunanDesa;
use App\Models\Pengaduan;
use App\Models\Pengumuman;
use App\Models\PerangkatDesa;
use App\Models\PotensiDesa;
use App\Models\ProfilDesa;
use App\Models\StatistikPenduduk;
use App\Models\StuntingDesa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Beranda
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    $beritas = Berita::where('status', 'published')
        ->latest('tanggal_publish')
        ->take(3)
        ->get();

    $perangkats = PerangkatDesa::orderBy('urutan')->take(4)->get();
    $potensis = PotensiDesa::where('status', 'published')->latest()->take(3)->get();
    $galeris = Galeri::latest()->take(6)->get();
    $statistik = StatistikPenduduk::orderByDesc('tahun')->first();

    return view('beranda', compact('beritas', 'perangkats', 'potensis', 'galeris', 'statistik'));
})->name('beranda');

/*
|--------------------------------------------------------------------------
| Profil Desa Publik
|--------------------------------------------------------------------------
*/

Route::get('/profil-desa', function () {
    $profils = ProfilDesa::latest()->get();

    return view('profil-desa', compact('profils'));
})->name('profil');

Route::get('/profil-desa/{slug}', function ($slug) {
    $profil = ProfilDesa::where('slug', $slug)->firstOrFail();

    return view('profil-desa-detail', compact('profil'));
})->name('profil.detail');

/*
|--------------------------------------------------------------------------
| Sejarah Desa Publik
|--------------------------------------------------------------------------
*/

Route::get('/sejarah-desa', function () {
    $profil = ProfilDesa::where('slug', 'sejarah-desa')->first();

    return view('sejarah-desa', compact('profil'));
})->name('sejarah');

/*
|--------------------------------------------------------------------------
| Visi Misi Publik
|--------------------------------------------------------------------------
*/

Route::get('/visi-misi', function () {
    $profil = ProfilDesa::where('slug', 'visi-misi')->first();

    return view('visi-misi', compact('profil'));
})->name('visi-misi');

/*
|--------------------------------------------------------------------------
| Data Desa / Dusun Publik
|--------------------------------------------------------------------------
*/

Route::get('/data-desa', function () {
    $dusuns = Dusun::orderBy('urutan')->get();

    return view('data-desa', compact('dusuns'));
})->name('data-desa');

/*
|--------------------------------------------------------------------------
| Wilayah Desa Publik
|--------------------------------------------------------------------------
*/

Route::get('/wilayah-desa', function () {
    $dusuns = Dusun::orderBy('urutan')->get();

    return view('wilayah-desa', compact('dusuns'));
})->name('wilayah');

/*
|--------------------------------------------------------------------------
| Peta Desa Publik
|--------------------------------------------------------------------------
*/

Route::get('/peta-desa', function () {
    return view('peta-desa');
})->name('peta');

/*
|--------------------------------------------------------------------------
| Pemerintahan Desa Publik
|--------------------------------------------------------------------------
*/

Route::get('/pemerintahan-desa', function () {
    $perangkats = PerangkatDesa::orderBy('urutan')->get();

    return view('pemerintahan-desa', compact('perangkats'));
})->name('pemerintahan');

/*
|--------------------------------------------------------------------------
| Lembaga Desa Publik
|--------------------------------------------------------------------------
*/

Route::get('/lembaga-desa', function () {
    $lembagas = LembagaDesa::where('status', 'published')
        ->latest()
        ->paginate(9);

    return view('lembaga-desa', compact('lembagas'));
})->name('lembaga');

Route::get('/lembaga-desa/{slug}', function ($slug) {
    $lembaga = LembagaDesa::where('slug', $slug)
        ->where('status', 'published')
        ->firstOrFail();

    return view('lembaga-desa-detail', compact('lembaga'));
})->name('lembaga.detail');

/*
|--------------------------------------------------------------------------
| Berita Publik
|--------------------------------------------------------------------------
*/

Route::get('/berita', function () {
    $beritas = Berita::where('status', 'published')
        ->latest('tanggal_publish')
        ->paginate(6);

    return view('berita', compact('beritas'));
})->name('berita');

Route::get('/berita/{slug}', function ($slug) {
    $berita = Berita::where('slug', $slug)
        ->where('status', 'published')
        ->firstOrFail();

    $berita->increment('views');

    return view('berita-detail', compact('berita'));
})->name('berita.detail');

/*
|--------------------------------------------------------------------------
| Pengumuman Publik
|--------------------------------------------------------------------------
*/

Route::get('/pengumuman', function () {
    $pengumumans = Pengumuman::where('status', 'published')
        ->latest('tanggal_publish')
        ->paginate(8);

    return view('pengumuman', compact('pengumumans'));
})->name('pengumuman');

Route::get('/pengumuman/{slug}', function ($slug) {
    $pengumuman = Pengumuman::where('slug', $slug)
        ->where('status', 'published')
        ->firstOrFail();

    return view('pengumuman-detail', compact('pengumuman'));
})->name('pengumuman.detail');

/*
|--------------------------------------------------------------------------
| Agenda Desa Publik
|--------------------------------------------------------------------------
*/

Route::get('/agenda', function () {
    $agendas = Agenda::where('status', 'published')
        ->orderBy('tanggal_mulai')
        ->paginate(10);

    return view('agenda', compact('agendas'));
})->name('agenda');

Route::get('/agenda/{slug}', function ($slug) {
    $agenda = Agenda::where('slug', $slug)
        ->where('status', 'published')
        ->firstOrFail();

    return view('agenda-detail', compact('agenda'));
})->name('agenda.detail');

/*
|--------------------------------------------------------------------------
| Potensi Desa Publik
|--------------------------------------------------------------------------
*/

Route::get('/potensi-desa', function () {
    $potensis = PotensiDesa::where('status', 'published')
        ->latest()
        ->paginate(9);

    return view('potensi-desa', compact('potensis'));
})->name('potensi');

Route::get('/potensi-desa/kategori/{kategori}', function ($kategori) {
    $kategoriData = [
        'alam' => [
            'judul' => 'Potensi Alam',
            'data' => ['Potensi Alam', 'Alam', 'alam'],
        ],
        'budaya' => [
            'judul' => 'Potensi Budaya',
            'data' => ['Potensi Budaya', 'Budaya', 'budaya'],
        ],
        'ekonomi' => [
            'judul' => 'Potensi Ekonomi',
            'data' => ['Potensi Ekonomi', 'Ekonomi', 'ekonomi'],
        ],
        'umkm' => [
            'judul' => 'UMKM',
            'data' => ['UMKM', 'Umkm', 'umkm'],
        ],
        'wisata' => [
            'judul' => 'Wisata',
            'data' => ['Wisata', 'wisata'],
        ],
    ];

    abort_if(! array_key_exists($kategori, $kategoriData), 404);

    $judulKategori = $kategoriData[$kategori]['judul'];

    $potensis = PotensiDesa::where('status', 'published')
        ->whereIn('kategori', $kategoriData[$kategori]['data'])
        ->latest()
        ->paginate(9);

    return view('potensi-kategori', compact(
        'potensis',
        'judulKategori',
        'kategori'
    ));
})->name('potensi.kategori');

Route::get('/potensi-desa/{slug}', function ($slug) {
    $potensi = PotensiDesa::where('slug', $slug)
        ->where('status', 'published')
        ->firstOrFail();

    return view('potensi-desa-detail', compact('potensi'));
})->name('potensi.detail');

/*
|--------------------------------------------------------------------------
| Layanan Desa Publik
|--------------------------------------------------------------------------
*/

Route::get('/layanan-desa', function () {
    $layanans = Layanan::where('status', 'published')
        ->latest()
        ->paginate(9);

    return view('layanan-desa', compact('layanans'));
})->name('layanan');

Route::get('/informasi-layanan', function () {
    $layanans = Layanan::where('status', 'published')
        ->latest()
        ->paginate(9);

    return view('informasi-layanan', compact('layanans'));
})->name('informasi-layanan');

Route::get('/persyaratan-administrasi', function () {
    $layanans = Layanan::where('status', 'published')
        ->latest()
        ->paginate(10);

    return view('persyaratan-administrasi', compact('layanans'));
})->name('persyaratan');

Route::get('/layanan-desa/{slug}', function ($slug) {
    $layanan = Layanan::where('slug', $slug)
        ->where('status', 'published')
        ->firstOrFail();

    return view('layanan-desa-detail', compact('layanan'));
})->name('layanan.detail');

/*
|--------------------------------------------------------------------------
| FAQ Publik
|--------------------------------------------------------------------------
*/

Route::get('/faq', function () {
    $faqs = Faq::where('status', 'published')
        ->orderBy('urutan')
        ->latest()
        ->get();

    return view('faq', compact('faqs'));
})->name('faq');

/*
|--------------------------------------------------------------------------
| Galeri Desa Publik
|--------------------------------------------------------------------------
*/

Route::get('/galeri', function () {
    $galeris = Galeri::latest()->paginate(12);

    return view('galeri', compact('galeris'));
})->name('galeri');

Route::get('/galeri/kategori/{kategori}', function ($kategori) {
    $kategoriData = [
        'kegiatan' => [
            'judul' => 'Foto Kegiatan',
            'data' => ['Foto Kegiatan', 'Kegiatan', 'kegiatan'],
        ],
        'pembangunan' => [
            'judul' => 'Pembangunan Desa',
            'data' => ['Pembangunan Desa', 'Pembangunan', 'pembangunan'],
        ],
        'pemerintahan' => [
            'judul' => 'Pemerintahan Desa',
            'data' => ['Pemerintahan Desa', 'Pemerintahan', 'pemerintahan'],
        ],
        'masyarakat' => [
            'judul' => 'Masyarakat',
            'data' => ['Masyarakat', 'masyarakat'],
        ],
    ];

    abort_if(! array_key_exists($kategori, $kategoriData), 404);

    $judulKategori = $kategoriData[$kategori]['judul'];

    $galeris = Galeri::whereIn('kategori', $kategoriData[$kategori]['data'])
        ->latest()
        ->paginate(12);

    return view('galeri-kategori', compact(
        'galeris',
        'judulKategori',
        'kategori'
    ));
})->name('galeri.kategori');

/*
|--------------------------------------------------------------------------
| Bansos Desa Publik
|--------------------------------------------------------------------------
*/

Route::get('/bansos-desa', function (Request $request) {
    $tahunAktif = $request->query('tahun');
    $dusunAktif = $request->query('dusun');

    $baseQuery = BansosDesa::where('status', 'published');

    if ($tahunAktif) {
        $baseQuery->where('tahun', $tahunAktif);
    }

    if ($dusunAktif) {
        $baseQuery->where('dusun', $dusunAktif);
    }

    $bansos = (clone $baseQuery)
        ->orderByDesc('tahun')
        ->latest()
        ->paginate(9)
        ->withQueryString();

    $tahunList = BansosDesa::where('status', 'published')
        ->select('tahun')
        ->distinct()
        ->orderByDesc('tahun')
        ->pluck('tahun');

    $dusunList = BansosDesa::where('status', 'published')
        ->whereNotNull('dusun')
        ->select('dusun')
        ->distinct()
        ->orderBy('dusun')
        ->pluck('dusun');

    $totalProgram = (clone $baseQuery)->count();
    $totalPenerima = (clone $baseQuery)->sum('jumlah_penerima');

    return view('bansos-desa', compact(
        'bansos',
        'tahunList',
        'dusunList',
        'tahunAktif',
        'dusunAktif',
        'totalProgram',
        'totalPenerima'
    ));
})->name('bansos');

Route::get('/bansos-desa/{slug}', function ($slug) {
    $bansos = BansosDesa::where('slug', $slug)
        ->where('status', 'published')
        ->firstOrFail();

    return view('bansos-desa-detail', compact('bansos'));
})->name('bansos.detail');

/*
|--------------------------------------------------------------------------
| Stunting Desa Publik
|--------------------------------------------------------------------------
*/

Route::get('/stunting-desa', function (Request $request) {
    $tahunAktif = $request->query('tahun');
    $dusunAktif = $request->query('dusun');

    $baseQuery = StuntingDesa::where('status', 'published');

    if ($tahunAktif) {
        $baseQuery->where('tahun', $tahunAktif);
    }

    if ($dusunAktif) {
        $baseQuery->where('dusun', $dusunAktif);
    }

    $stuntings = (clone $baseQuery)
        ->orderByDesc('tahun')
        ->latest()
        ->paginate(9)
        ->withQueryString();

    $tahunList = StuntingDesa::where('status', 'published')
        ->select('tahun')
        ->distinct()
        ->orderByDesc('tahun')
        ->pluck('tahun');

    $dusunList = StuntingDesa::where('status', 'published')
        ->whereNotNull('dusun')
        ->select('dusun')
        ->distinct()
        ->orderBy('dusun')
        ->pluck('dusun');

    $totalData = (clone $baseQuery)->count();
    $totalDiperiksa = (clone $baseQuery)->sum('jumlah_balita_diperiksa');
    $totalStunting = (clone $baseQuery)->sum('jumlah_balita_stunting');

    $persentaseTotal = $totalDiperiksa > 0
        ? round(($totalStunting / $totalDiperiksa) * 100, 2)
        : 0;

    return view('stunting-desa', compact(
        'stuntings',
        'tahunList',
        'dusunList',
        'tahunAktif',
        'dusunAktif',
        'totalData',
        'totalDiperiksa',
        'totalStunting',
        'persentaseTotal'
    ));
})->name('stunting');

Route::get('/stunting-desa/{slug}', function ($slug) {
    $stunting = StuntingDesa::where('slug', $slug)
        ->where('status', 'published')
        ->firstOrFail();

    return view('stunting-desa-detail', compact('stunting'));
})->name('stunting.detail');

/*
|--------------------------------------------------------------------------
| Pembangunan Desa Publik
|--------------------------------------------------------------------------
*/

Route::get('/pembangunan-desa', function (Request $request) {
    $tahunAktif = $request->query('tahun');
    $statusAktif = $request->query('status_pembangunan');

    $baseQuery = PembangunanDesa::where('status', 'published');

    if ($tahunAktif) {
        $baseQuery->where('tahun', $tahunAktif);
    }

    if ($statusAktif) {
        $baseQuery->where('status_pembangunan', $statusAktif);
    }

    $pembangunans = (clone $baseQuery)
        ->orderByDesc('tahun')
        ->latest()
        ->paginate(9)
        ->withQueryString();

    $tahunList = PembangunanDesa::where('status', 'published')
        ->select('tahun')
        ->distinct()
        ->orderByDesc('tahun')
        ->pluck('tahun');

    $totalKegiatan = (clone $baseQuery)->count();
    $totalAnggaran = (clone $baseQuery)->sum('nilai_anggaran');
    $totalRealisasi = (clone $baseQuery)->sum('nilai_realisasi');
    $rataProgres = round((clone $baseQuery)->avg('progres') ?? 0, 2);

    return view('pembangunan-desa', compact(
        'pembangunans',
        'tahunList',
        'tahunAktif',
        'statusAktif',
        'totalKegiatan',
        'totalAnggaran',
        'totalRealisasi',
        'rataProgres'
    ));
})->name('pembangunan');

Route::get('/pembangunan-desa/{slug}', function ($slug) {
    $pembangunan = PembangunanDesa::where('slug', $slug)
        ->where('status', 'published')
        ->firstOrFail();

    return view('pembangunan-desa-detail', compact('pembangunan'));
})->name('pembangunan.detail');

/*
|--------------------------------------------------------------------------
| Dokumen Desa Publik
|--------------------------------------------------------------------------
*/

Route::get('/dokumen', function () {
    $dokumens = Dokumen::where('status', 'published')
        ->latest()
        ->paginate(10);

    return view('dokumen', compact('dokumens'));
})->name('dokumen');

Route::get('/dokumen/{dokumen}/download', function (Dokumen $dokumen) {
    abort_if($dokumen->status !== 'published', 404);

    if (! $dokumen->file) {
        abort(404);
    }

    $filePath = storage_path('app/public/' . ltrim($dokumen->file, '/\\'));

    if (! file_exists($filePath)) {
        abort(404);
    }

    $dokumen->increment('jumlah_download');

    return response()->download($filePath, basename($dokumen->file));
})->name('dokumen.download');

Route::get('/dokumen/{slug}', function ($slug) {
    $dokumen = Dokumen::where('slug', $slug)
        ->where('status', 'published')
        ->firstOrFail();

    return view('dokumen-detail', compact('dokumen'));
})->name('dokumen.detail');

/*
|--------------------------------------------------------------------------
| APBDesa Publik
|--------------------------------------------------------------------------
*/

Route::get('/apbdesa', function () {
    $tahunAktif = request('tahun');

    $baseQuery = Apbdesa::query();

    if ($tahunAktif) {
        $baseQuery->where('tahun', $tahunAktif);
    }

    $apbdesas = (clone $baseQuery)
        ->orderByDesc('tahun')
        ->latest()
        ->paginate(12);

    $tahunList = Apbdesa::select('tahun')
        ->distinct()
        ->orderByDesc('tahun')
        ->pluck('tahun');

    $totalAnggaran = (clone $baseQuery)->sum('anggaran');
    $totalRealisasi = (clone $baseQuery)->sum('realisasi');
    $totalSisa = $totalAnggaran - $totalRealisasi;

    return view('apbdesa', compact(
        'apbdesas',
        'tahunList',
        'tahunAktif',
        'totalAnggaran',
        'totalRealisasi',
        'totalSisa'
    ));
})->name('apbdesa');

/*
|--------------------------------------------------------------------------
| Statistik Kependudukan Publik
|--------------------------------------------------------------------------
*/

Route::get('/statistik-kependudukan', function () {
    $tahunAktif = StatistikPenduduk::max('tahun');

    $statistik = StatistikPenduduk::where('tahun', $tahunAktif)
        ->orderByDesc('jumlah_penduduk')
        ->first();

    $statistiks = StatistikPenduduk::where('tahun', $tahunAktif)
        ->orderBy('kategori')
        ->orderByDesc('jumlah')
        ->get();

    $historis = StatistikPenduduk::orderByDesc('tahun')->paginate(15);
    $dusuns = Dusun::orderBy('urutan')->get();

    return view('statistik-kependudukan', compact('statistik', 'statistiks', 'historis', 'tahunAktif', 'dusuns'));
})->name('statistik');

/*
|--------------------------------------------------------------------------
| Pengaduan Masyarakat Publik
|--------------------------------------------------------------------------
*/

Route::get('/pengaduan', function () {
    return view('pengaduan');
})->name('pengaduan');

Route::post('/pengaduan', function (Request $request) {
    $request->validate([
        'nama' => 'required|string|max:255',
        'email' => 'nullable|email|max:255',
        'nomor_hp' => 'nullable|string|max:30',
        'judul' => 'required|string|max:255',
        'isi' => 'required|string',
    ]);

    Pengaduan::create([
        'nama' => $request->nama,
        'email' => $request->email,
        'nomor_hp' => $request->nomor_hp,
        'judul' => $request->judul,
        'isi' => $request->isi,
        'isi_pengaduan' => $request->isi,
        'status' => 'baru',
        'tanggapan' => null,
    ]);

    return redirect()
        ->route('pengaduan')
        ->with('success', 'Pengaduan berhasil dikirim. Terima kasih atas laporan Anda.');
})->name('pengaduan.store');

/*
|--------------------------------------------------------------------------
| Kontak Publik
|--------------------------------------------------------------------------
*/

Route::get('/kontak-kami', function () {
    return view('kontak-kami');
})->name('kontak');

/*
|--------------------------------------------------------------------------
| Pencarian Website Publik
|--------------------------------------------------------------------------
*/

Route::get('/pencarian', function (Request $request) {
    $keyword = trim((string) $request->query('q', ''));
    $results = collect();

    $matchCategory = function (array $labels) use ($keyword) {
        $term = mb_strtolower($keyword);

        foreach ($labels as $label) {
            $label = mb_strtolower($label);
            if (str_contains($label, $term) || str_contains($term, $label)) {
                return true;
            }
        }

        return false;
    };

    $pushResults = function ($items, string $type, callable $title, callable $summary, callable $url, string $icon = 'fa-solid fa-circle-info') use (&$results) {
        foreach ($items as $item) {
            $results->push([
                'judul' => $title($item),
                'tipe' => $type,
                'ringkasan' => $summary($item),
                'url' => $url($item),
                'icon' => $icon,
            ]);
        }
    };

    if ($keyword !== '') {
        $beritasQuery = Berita::where('status', 'published');
        if (! $matchCategory(['berita', 'kabar', 'artikel'])) {
            $beritasQuery->where(function ($query) use ($keyword) {
                $query->where('judul', 'like', "%{$keyword}%")
                    ->orWhere('ringkasan', 'like', "%{$keyword}%")
                    ->orWhere('isi', 'like', "%{$keyword}%");
            });
        }
        $pushResults(
            $beritasQuery->latest('tanggal_publish')->take(10)->get(),
            'Berita Desa',
            fn ($item) => $item->judul,
            fn ($item) => $item->ringkasan ?: strip_tags($item->isi ?? ''),
            fn ($item) => route('berita.detail', $item->slug),
            'fa-regular fa-newspaper'
        );

        $pengumumanQuery = Pengumuman::where('status', 'published');
        if (! $matchCategory(['pengumuman', 'pemberitahuan', 'informasi resmi'])) {
            $pengumumanQuery->where(function ($query) use ($keyword) {
                $query->where('judul', 'like', "%{$keyword}%")
                    ->orWhere('isi', 'like', "%{$keyword}%");
            });
        }
        $pushResults(
            $pengumumanQuery->latest('tanggal_publish')->take(10)->get(),
            'Pengumuman',
            fn ($item) => $item->judul,
            fn ($item) => strip_tags($item->isi ?? ''),
            fn ($item) => route('pengumuman.detail', $item->slug),
            'fa-solid fa-bullhorn'
        );

        $agendaQuery = Agenda::where('status', 'published');
        if (! $matchCategory(['agenda', 'jadwal', 'kegiatan'])) {
            $agendaQuery->where(function ($query) use ($keyword) {
                $query->where('judul', 'like', "%{$keyword}%")
                    ->orWhere('deskripsi', 'like', "%{$keyword}%")
                    ->orWhere('lokasi', 'like', "%{$keyword}%");
            });
        }
        $pushResults(
            $agendaQuery->orderBy('tanggal_mulai')->take(10)->get(),
            'Agenda Desa',
            fn ($item) => $item->judul,
            fn ($item) => strip_tags($item->deskripsi ?? ''),
            fn ($item) => route('agenda.detail', $item->slug),
            'fa-regular fa-calendar-days'
        );

        $potensiQuery = PotensiDesa::where('status', 'published');
        if (! $matchCategory(['umkm', 'potensi', 'produk', 'usaha', 'warga lokal'])) {
            $potensiQuery->where(function ($query) use ($keyword) {
                $query->where('judul', 'like', "%{$keyword}%")
                    ->orWhere('deskripsi', 'like', "%{$keyword}%")
                    ->orWhere('kategori', 'like', "%{$keyword}%");
            });
        }
        $pushResults(
            $potensiQuery->latest()->take(10)->get(),
            'UMKM/Potensi',
            fn ($item) => $item->judul,
            fn ($item) => strip_tags($item->deskripsi ?? ''),
            fn ($item) => route('potensi.detail', $item->slug),
            'fa-solid fa-store'
        );

        $layananQuery = Layanan::where('status', 'published');
        if (! $matchCategory(['layanan', 'surat', 'administrasi', 'persyaratan'])) {
            $layananQuery->where(function ($query) use ($keyword) {
                $query->where('judul', 'like', "%{$keyword}%")
                    ->orWhere('deskripsi', 'like', "%{$keyword}%")
                    ->orWhere('persyaratan', 'like', "%{$keyword}%");
            });
        }
        $pushResults(
            $layananQuery->latest()->take(10)->get(),
            'Layanan Desa',
            fn ($item) => $item->judul,
            fn ($item) => strip_tags($item->deskripsi ?? ''),
            fn ($item) => route('layanan.detail', $item->slug),
            'fa-solid fa-list-check'
        );

        $profilQuery = ProfilDesa::query();
        if (! $matchCategory(['profil', 'sejarah', 'visi', 'misi', 'desa'])) {
            $profilQuery->where(function ($query) use ($keyword) {
                $query->where('judul', 'like', "%{$keyword}%")
                    ->orWhere('isi', 'like', "%{$keyword}%");
            });
        }
        $pushResults(
            $profilQuery->latest()->take(10)->get(),
            'Profil Desa',
            fn ($item) => $item->judul,
            fn ($item) => strip_tags($item->isi ?? ''),
            fn ($item) => route('profil.detail', $item->slug),
            'fa-solid fa-landmark'
        );

        $lembagaQuery = LembagaDesa::where('status', 'published');
        if (! $matchCategory(['lembaga', 'bpd', 'organisasi'])) {
            $lembagaQuery->where(function ($query) use ($keyword) {
                $query->where('nama_lembaga', 'like', "%{$keyword}%")
                    ->orWhere('kategori', 'like', "%{$keyword}%")
                    ->orWhere('ketua', 'like', "%{$keyword}%")
                    ->orWhere('deskripsi', 'like', "%{$keyword}%");
            });
        }
        $pushResults(
            $lembagaQuery->latest()->take(10)->get(),
            'Lembaga Desa',
            fn ($item) => $item->nama_lembaga,
            fn ($item) => strip_tags($item->deskripsi ?? ''),
            fn ($item) => route('lembaga.detail', $item->slug),
            'fa-solid fa-people-group'
        );

        $faqQuery = Faq::where('status', 'published');
        if (! $matchCategory(['faq', 'pertanyaan', 'jawaban'])) {
            $faqQuery->where(function ($query) use ($keyword) {
                $query->where('pertanyaan', 'like', "%{$keyword}%")
                    ->orWhere('jawaban', 'like', "%{$keyword}%")
                    ->orWhere('kategori', 'like', "%{$keyword}%");
            });
        }
        $pushResults(
            $faqQuery->orderBy('urutan')->take(10)->get(),
            'FAQ',
            fn ($item) => $item->pertanyaan,
            fn ($item) => strip_tags($item->jawaban ?? ''),
            fn ($item) => route('faq'),
            'fa-regular fa-circle-question'
        );

        $dokumenQuery = Dokumen::where('status', 'published');
        if (! $matchCategory(['dokumen', 'arsip', 'file'])) {
            $dokumenQuery->where(function ($query) use ($keyword) {
                $query->where('judul', 'like', "%{$keyword}%")
                    ->orWhere('kategori', 'like', "%{$keyword}%")
                    ->orWhere('deskripsi', 'like', "%{$keyword}%");
            });
        }
        $pushResults(
            $dokumenQuery->latest()->take(10)->get(),
            'Dokumen Desa',
            fn ($item) => $item->judul,
            fn ($item) => strip_tags($item->deskripsi ?? ''),
            fn ($item) => route('dokumen.detail', $item->slug),
            'fa-regular fa-folder-open'
        );

        $bansosQuery = BansosDesa::where('status', 'published');
        if (! $matchCategory(['bansos', 'bantuan sosial', 'bantuan'])) {
            $bansosQuery->where(function ($query) use ($keyword) {
                $query->where('nama_program', 'like', "%{$keyword}%")
                    ->orWhere('kategori', 'like', "%{$keyword}%")
                    ->orWhere('dusun', 'like', "%{$keyword}%")
                    ->orWhere('sumber_dana', 'like', "%{$keyword}%")
                    ->orWhere('deskripsi', 'like', "%{$keyword}%");
            });
        }
        $pushResults(
            $bansosQuery->latest()->take(10)->get(),
            'Bansos',
            fn ($item) => $item->nama_program,
            fn ($item) => strip_tags($item->deskripsi ?? ''),
            fn ($item) => route('bansos.detail', $item->slug),
            'fa-solid fa-box-open'
        );

        $stuntingQuery = StuntingDesa::where('status', 'published');
        if (! $matchCategory(['stunting', 'balita', 'kesehatan'])) {
            $stuntingQuery->where(function ($query) use ($keyword) {
                $query->where('judul', 'like', "%{$keyword}%")
                    ->orWhere('dusun', 'like', "%{$keyword}%")
                    ->orWhere('keterangan', 'like', "%{$keyword}%");
            });
        }
        $pushResults(
            $stuntingQuery->latest()->take(10)->get(),
            'Stunting',
            fn ($item) => $item->judul,
            fn ($item) => strip_tags($item->keterangan ?? ''),
            fn ($item) => route('stunting.detail', $item->slug),
            'fa-solid fa-heart-pulse'
        );

        $pembangunanQuery = PembangunanDesa::where('status', 'published');
        if (! $matchCategory(['pembangunan', 'idm', 'infrastruktur'])) {
            $pembangunanQuery->where(function ($query) use ($keyword) {
                $query->where('nama_kegiatan', 'like', "%{$keyword}%")
                    ->orWhere('lokasi', 'like', "%{$keyword}%")
                    ->orWhere('sumber_dana', 'like', "%{$keyword}%")
                    ->orWhere('status_pembangunan', 'like', "%{$keyword}%")
                    ->orWhere('deskripsi', 'like', "%{$keyword}%");
            });
        }
        $pushResults(
            $pembangunanQuery->latest()->take(10)->get(),
            'Pembangunan/IDM',
            fn ($item) => $item->nama_kegiatan,
            fn ($item) => strip_tags($item->deskripsi ?? ''),
            fn ($item) => route('pembangunan.detail', $item->slug),
            'fa-solid fa-chart-line'
        );

        $galeriQuery = Galeri::query();
        if (! $matchCategory(['galeri', 'foto', 'dokumentasi'])) {
            $galeriQuery->where(function ($query) use ($keyword) {
                $query->where('judul', 'like', "%{$keyword}%")
                    ->orWhere('deskripsi', 'like', "%{$keyword}%")
                    ->orWhere('kategori', 'like', "%{$keyword}%");
            });
        }
        $pushResults(
            $galeriQuery->latest()->take(10)->get(),
            'Galeri Desa',
            fn ($item) => $item->judul,
            fn ($item) => strip_tags($item->deskripsi ?? ''),
            fn ($item) => route('galeri'),
            'fa-regular fa-image'
        );
    }

    $results = $results->take(80)->values();

    return view('pencarian', compact('keyword', 'results'));
})->name('pencarian');

/*
|--------------------------------------------------------------------------
| Login Admin
|--------------------------------------------------------------------------
*/

Route::get('/admin/login', [AdminLoginController::class, 'showLogin'])
    ->name('login');

Route::post('/admin/login', [AdminLoginController::class, 'login'])
    ->name('admin.login.process');

Route::get('/admin/lupa-password', [AdminLoginController::class, 'showForgotPassword'])
    ->name('password.forgot');

Route::post('/admin/lupa-password/kirim-otp', [AdminLoginController::class, 'sendForgotOtp'])
    ->name('password.otp.send');

Route::post('/admin/lupa-password/reset', [AdminLoginController::class, 'processForgotPassword'])
    ->name('password.forgot.process');

/*
|--------------------------------------------------------------------------
| Area Admin
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    Route::get('/admin/ganti-password', [AdminLoginController::class, 'showChangePassword'])
        ->name('admin.password.change');

    Route::post('/admin/ganti-password', [AdminLoginController::class, 'processChangePassword'])
        ->name('admin.password.change.process');

    Route::post('/admin/logout', [AdminLoginController::class, 'logout'])
        ->name('admin.logout');

    Route::get('/admin/dashboard', function () {
        $jumlahBerita = Berita::count();
        $jumlahBeritaTampil = Berita::where('status', 'published')->count();
        $jumlahBeritaDraft = Berita::where('status', 'draft')->count();

        $jumlahPengumuman = Pengumuman::count();
        $jumlahPengumumanTampil = Pengumuman::where('status', 'published')->count();
        $jumlahPengumumanDraft = Pengumuman::where('status', 'draft')->count();

        $jumlahProfil = ProfilDesa::count();
        $jumlahDusun = Dusun::count();
        $jumlahPerangkat = PerangkatDesa::count();
        $jumlahLembaga = LembagaDesa::count();
        $jumlahAgenda = Agenda::count();
        $jumlahPotensi = PotensiDesa::count();
        $jumlahLayanan = Layanan::count();
        $jumlahFaq = Faq::count();
        $jumlahBansos = BansosDesa::count();
        $jumlahStunting = StuntingDesa::count();
        $jumlahPembangunan = PembangunanDesa::count();
        $jumlahGaleri = Galeri::count();
        $jumlahDokumen = Dokumen::count();
        $jumlahPengaduan = Pengaduan::count();
        $jumlahApbdesa = Apbdesa::count();
        $jumlahStatistik = StatistikPenduduk::count();

        $totalPenduduk = Dusun::sum('jumlah_penduduk');
        $totalKK = Dusun::sum('jumlah_kk');

        $totalAnggaranApbdesa = Apbdesa::sum('anggaran');
        $totalRealisasiApbdesa = Apbdesa::sum('realisasi');

        return view('admin.dashboard', compact(
            'jumlahBerita',
            'jumlahBeritaTampil',
            'jumlahBeritaDraft',
            'jumlahPengumuman',
            'jumlahPengumumanTampil',
            'jumlahPengumumanDraft',
            'jumlahProfil',
            'jumlahDusun',
            'jumlahPerangkat',
            'jumlahLembaga',
            'jumlahAgenda',
            'jumlahPotensi',
            'jumlahLayanan',
            'jumlahFaq',
            'jumlahBansos',
            'jumlahStunting',
            'jumlahPembangunan',
            'jumlahGaleri',
            'jumlahDokumen',
            'jumlahPengaduan',
            'jumlahApbdesa',
            'jumlahStatistik',
            'totalPenduduk',
            'totalKK',
            'totalAnggaranApbdesa',
            'totalRealisasiApbdesa'
        ));
    })->name('admin.dashboard');

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::resource('berita', BeritaController::class)->except(['show']);
        Route::resource('pengumuman', PengumumanController::class)->except(['show']);
        Route::resource('profil-desa', ProfilDesaController::class)->except(['show']);
        Route::resource('dusun', DusunController::class)->except(['show']);
        Route::resource('perangkat-desa', PerangkatDesaController::class)->except(['show']);
        Route::resource('lembaga-desa', LembagaDesaController::class)->except(['show']);
        Route::resource('agenda', AgendaController::class)->except(['show']);
        Route::resource('potensi-desa', PotensiDesaController::class)->except(['show']);
        Route::resource('layanan', LayananController::class)->except(['show']);
        Route::resource('faq', FaqController::class)->except(['show']);
        Route::resource('bansos-desa', BansosDesaController::class)->except(['show']);
        Route::resource('stunting-desa', StuntingDesaController::class)->except(['show']);
        Route::resource('pembangunan-desa', PembangunanDesaController::class)->except(['show']);
        Route::resource('galeri', GaleriController::class)->except(['show']);
        Route::resource('dokumen', DokumenController::class)->except(['show']);
        Route::resource('pengaduan', PengaduanController::class)->only(['index', 'edit', 'update', 'destroy']);
        Route::resource('apbdesa', ApbdesaController::class)->except(['show']);
        Route::resource('statistik-penduduk', StatistikPendudukController::class)->except(['show']);

        Route::get('pengaturan', [PengaturanWebsiteController::class, 'index'])
            ->name('pengaturan.index');

        Route::put('pengaturan', [PengaturanWebsiteController::class, 'update'])
            ->name('pengaturan.update');
    });
});

Route::get('/kkn-patch-check', function () {
    return 'KKN MATOBE UNP 2026 PATCH V7 AKTIF - header DESA MATOBE, subtitle Kecamatan Sipora Selatan, ikon footer putih, dan footer bawah sudah dirapikan.';
})->name('kkn.patch.check');
