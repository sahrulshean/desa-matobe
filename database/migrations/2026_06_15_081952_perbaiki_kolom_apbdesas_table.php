<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('apbdesas', function (Blueprint $table) {
            if (!Schema::hasColumn('apbdesas', 'tahun')) {
                $table->integer('tahun')->nullable();
            }

            if (!Schema::hasColumn('apbdesas', 'jenis')) {
                $table->string('jenis')->nullable()->after('tahun');
            }

            if (!Schema::hasColumn('apbdesas', 'uraian')) {
                $table->string('uraian')->nullable()->after('jenis');
            }

            if (!Schema::hasColumn('apbdesas', 'anggaran')) {
                $table->decimal('anggaran', 15, 2)->default(0)->after('uraian');
            }

            if (!Schema::hasColumn('apbdesas', 'realisasi')) {
                $table->decimal('realisasi', 15, 2)->default(0)->after('anggaran');
            }

            if (!Schema::hasColumn('apbdesas', 'keterangan')) {
                $table->text('keterangan')->nullable()->after('realisasi');
            }

            if (!Schema::hasColumn('apbdesas', 'created_at')) {
                $table->timestamp('created_at')->nullable();
            }

            if (!Schema::hasColumn('apbdesas', 'updated_at')) {
                $table->timestamp('updated_at')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('apbdesas', function (Blueprint $table) {
            if (Schema::hasColumn('apbdesas', 'updated_at')) {
                $table->dropColumn('updated_at');
            }

            if (Schema::hasColumn('apbdesas', 'created_at')) {
                $table->dropColumn('created_at');
            }

            if (Schema::hasColumn('apbdesas', 'keterangan')) {
                $table->dropColumn('keterangan');
            }

            if (Schema::hasColumn('apbdesas', 'realisasi')) {
                $table->dropColumn('realisasi');
            }

            if (Schema::hasColumn('apbdesas', 'anggaran')) {
                $table->dropColumn('anggaran');
            }

            if (Schema::hasColumn('apbdesas', 'uraian')) {
                $table->dropColumn('uraian');
            }

            if (Schema::hasColumn('apbdesas', 'jenis')) {
                $table->dropColumn('jenis');
            }

            if (Schema::hasColumn('apbdesas', 'tahun')) {
                $table->dropColumn('tahun');
            }
        });
    }
};