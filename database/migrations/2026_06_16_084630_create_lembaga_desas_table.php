<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('lembaga_desas')) {
            Schema::create('lembaga_desas', function (Blueprint $table) {
                $table->id();
                $table->string('nama_lembaga');
                $table->string('slug')->unique();
                $table->string('kategori')->nullable();
                $table->string('ketua')->nullable();
                $table->string('kontak')->nullable();
                $table->string('alamat')->nullable();
                $table->longText('deskripsi')->nullable();
                $table->enum('status', ['published', 'draft'])->default('published');
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('lembaga_desas');
    }
};