<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('pembangunan_desas')) {
            Schema::create('pembangunan_desas', function (Blueprint $table) {
                $table->id();
                $table->string('nama_kegiatan');
                $table->string('slug')->unique();
                $table->string('lokasi')->nullable();
                $table->string('sumber_dana')->nullable();
                $table->year('tahun');
                $table->decimal('nilai_anggaran', 18, 2)->default(0);
                $table->decimal('nilai_realisasi', 18, 2)->default(0);
                $table->integer('progres')->default(0);
                $table->enum('status_pembangunan', ['perencanaan', 'berjalan', 'selesai', 'tertunda'])->default('perencanaan');
                $table->longText('deskripsi')->nullable();
                $table->enum('status', ['published', 'draft'])->default('published');
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('pembangunan_desas');
    }
};