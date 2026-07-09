<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('stunting_desas')) {
            Schema::create('stunting_desas', function (Blueprint $table) {
                $table->id();
                $table->string('judul');
                $table->string('slug')->unique();
                $table->string('dusun')->nullable();
                $table->year('tahun');
                $table->integer('jumlah_balita_diperiksa')->default(0);
                $table->integer('jumlah_balita_normal')->default(0);
                $table->integer('jumlah_balita_berisiko')->default(0);
                $table->integer('jumlah_balita_stunting')->default(0);
                $table->longText('keterangan')->nullable();
                $table->enum('status', ['published', 'draft'])->default('published');
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('stunting_desas');
    }
};