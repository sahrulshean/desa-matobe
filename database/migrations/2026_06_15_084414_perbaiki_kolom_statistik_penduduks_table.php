<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('statistik_penduduks', function (Blueprint $table) {
            if (!Schema::hasColumn('statistik_penduduks', 'tahun')) {
                $table->integer('tahun')->nullable();
            }

            if (!Schema::hasColumn('statistik_penduduks', 'jumlah_penduduk')) {
                $table->integer('jumlah_penduduk')->default(0);
            }

            if (!Schema::hasColumn('statistik_penduduks', 'jumlah_kk')) {
                $table->integer('jumlah_kk')->default(0);
            }

            if (!Schema::hasColumn('statistik_penduduks', 'laki_laki')) {
                $table->integer('laki_laki')->default(0);
            }

            if (!Schema::hasColumn('statistik_penduduks', 'perempuan')) {
                $table->integer('perempuan')->default(0);
            }

            if (!Schema::hasColumn('statistik_penduduks', 'usia_0_17')) {
                $table->integer('usia_0_17')->default(0);
            }

            if (!Schema::hasColumn('statistik_penduduks', 'usia_18_55')) {
                $table->integer('usia_18_55')->default(0);
            }

            if (!Schema::hasColumn('statistik_penduduks', 'usia_56_keatas')) {
                $table->integer('usia_56_keatas')->default(0);
            }

            if (!Schema::hasColumn('statistik_penduduks', 'keterangan')) {
                $table->text('keterangan')->nullable();
            }
        });
    }

    public function down(): void
    {
        //
    }
};