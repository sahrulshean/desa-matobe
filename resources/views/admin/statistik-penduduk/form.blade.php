<div style="display:grid; grid-template-columns:repeat(2, 1fr); gap:16px;">
    <div style="margin-bottom:16px;">
        <label>Tahun</label>
        <input type="number" name="tahun" value="{{ old('tahun', $statistik->tahun ?? date('Y')) }}">
        @error('tahun') <p style="color:red;">{{ $message }}</p> @enderror
    </div>

    <div style="margin-bottom:16px;">
        <label>Jumlah Penduduk</label>
        <input type="number" name="jumlah_penduduk" value="{{ old('jumlah_penduduk', $statistik->jumlah_penduduk ?? 0) }}">
        @error('jumlah_penduduk') <p style="color:red;">{{ $message }}</p> @enderror
    </div>

    <div style="margin-bottom:16px;">
        <label>Jumlah KK</label>
        <input type="number" name="jumlah_kk" value="{{ old('jumlah_kk', $statistik->jumlah_kk ?? 0) }}">
        @error('jumlah_kk') <p style="color:red;">{{ $message }}</p> @enderror
    </div>

    <div style="margin-bottom:16px;">
        <label>Laki-laki</label>
        <input type="number" name="laki_laki" value="{{ old('laki_laki', $statistik->laki_laki ?? 0) }}">
        @error('laki_laki') <p style="color:red;">{{ $message }}</p> @enderror
    </div>

    <div style="margin-bottom:16px;">
        <label>Perempuan</label>
        <input type="number" name="perempuan" value="{{ old('perempuan', $statistik->perempuan ?? 0) }}">
        @error('perempuan') <p style="color:red;">{{ $message }}</p> @enderror
    </div>

    <div style="margin-bottom:16px;">
        <label>Usia 0 - 17 Tahun</label>
        <input type="number" name="usia_0_17" value="{{ old('usia_0_17', $statistik->usia_0_17 ?? 0) }}">
        @error('usia_0_17') <p style="color:red;">{{ $message }}</p> @enderror
    </div>

    <div style="margin-bottom:16px;">
        <label>Usia 18 - 55 Tahun</label>
        <input type="number" name="usia_18_55" value="{{ old('usia_18_55', $statistik->usia_18_55 ?? 0) }}">
        @error('usia_18_55') <p style="color:red;">{{ $message }}</p> @enderror
    </div>

    <div style="margin-bottom:16px;">
        <label>Usia 56 Tahun ke Atas</label>
        <input type="number" name="usia_56_keatas" value="{{ old('usia_56_keatas', $statistik->usia_56_keatas ?? 0) }}">
        @error('usia_56_keatas') <p style="color:red;">{{ $message }}</p> @enderror
    </div>
</div>

<div style="margin-bottom:16px;">
    <label>Keterangan</label>
    <textarea name="keterangan">{{ old('keterangan', $statistik->keterangan ?? '') }}</textarea>
    @error('keterangan') <p style="color:red;">{{ $message }}</p> @enderror
</div>

<style>
    @media (max-width: 800px) {
        form div[style*="repeat(2"] {
            grid-template-columns: 1fr !important;
        }
    }
</style>