<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('instruktur', function (Blueprint $table) {
            $table->id();
            $table->string('nama_instruktur', 100);
            $table->string('nomor_lisensi', 50)->unique();
            $table->string('cabang_olahraga', 50);
            $table->string('mitra_venue', 100);
            $table->string('no_hp', 20)->nullable();
            $table->enum('status', ['Aktif', 'Nonaktif'])->default('Aktif');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('instruktur');
    }
};
