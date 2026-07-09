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
                $table->string('email')->nullable()->after('nama');
            }

            if (!Schema::hasColumn('pengaduans', 'nomor_hp')) {
                $table->string('nomor_hp')->nullable()->after('email');
            }

            if (!Schema::hasColumn('pengaduans', 'tanggapan')) {
                $table->text('tanggapan')->nullable()->after('status');
            }
        });
    }

    public function down(): void
    {
        Schema::table('pengaduans', function (Blueprint $table) {
            if (Schema::hasColumn('pengaduans', 'tanggapan')) {
                $table->dropColumn('tanggapan');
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