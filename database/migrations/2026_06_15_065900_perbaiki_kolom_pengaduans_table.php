<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengaduans', function (Blueprint $table) {
            if (!Schema::hasColumn('pengaduans', 'email')) {
                $table->string('email')->nullable();
            }

            if (!Schema::hasColumn('pengaduans', 'nomor_hp')) {
                $table->string('nomor_hp')->nullable();
            }

            if (!Schema::hasColumn('pengaduans', 'judul')) {
                $table->string('judul')->nullable();
            }

            if (!Schema::hasColumn('pengaduans', 'isi')) {
                $table->text('isi')->nullable();
            }

            if (!Schema::hasColumn('pengaduans', 'status')) {
                $table->string('status')->default('baru');
            }

            if (!Schema::hasColumn('pengaduans', 'tanggapan')) {
                $table->text('tanggapan')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('pengaduans', function (Blueprint $table) {
            if (Schema::hasColumn('pengaduans', 'tanggapan')) {
                $table->dropColumn('tanggapan');
            }

            if (Schema::hasColumn('pengaduans', 'status')) {
                $table->dropColumn('status');
            }

            if (Schema::hasColumn('pengaduans', 'isi')) {
                $table->dropColumn('isi');
            }

            if (Schema::hasColumn('pengaduans', 'judul')) {
                $table->dropColumn('judul');
            }

            if (Schema::hasColumn('pengaduans', 'nomor_hp')) {
                $table->dropColumn('nomor_hp');
            }

            if (Schema::hasColumn('pengaduans', 'email')) {
                $table->dropColumn('email');
            }
        });
    }
};