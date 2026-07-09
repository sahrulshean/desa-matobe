<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('bansos_desas')) {
            Schema::create('bansos_desas', function (Blueprint $table) {
                $table->id();
                $table->string('nama_program');
                $table->string('slug')->unique();
                $table->string('kategori')->nullable();
                $table->string('dusun')->nullable();
                $table->string('sumber_dana')->nullable();
                $table->year('tahun');
                $table->integer('jumlah_penerima')->default(0);
                $table->longText('deskripsi')->nullable();
                $table->enum('status', ['published', 'draft'])->default('published');
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('bansos_desas');
    }
};