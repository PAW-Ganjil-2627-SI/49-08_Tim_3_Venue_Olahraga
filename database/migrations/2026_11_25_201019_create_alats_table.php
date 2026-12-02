<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('alats', function (Blueprint $table) {
        $table->id();
        $table->string('nama_alat');
        $table->enum('kategori', ['Raket', 'Bola', 'Rompi', 'Lainnya']);
        $table->enum('kondisi', ['Baik', 'Rusak Ringan', 'Rusak Berat']);
        $table->unsignedInteger('stok')->default(0);
        $table->decimal('tarif_sewa', 10, 2);
        $table->text('keterangan')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alats');
    }
};
