<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('courts', function (Blueprint $table) {
            $table->string('jenis_permukaan', 30)->nullable()->after('jenis_olahraga');
            $table->decimal('panjang', 5, 2)->nullable()->after('jenis_permukaan');
            $table->decimal('lebar', 5, 2)->nullable()->after('panjang');
            $table->string('status_fisik', 20)->default('Baik')->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('courts', function (Blueprint $table) {
            $table->dropColumn(['jenis_permukaan', 'panjang', 'lebar', 'status_fisik']);
        });
    }
};