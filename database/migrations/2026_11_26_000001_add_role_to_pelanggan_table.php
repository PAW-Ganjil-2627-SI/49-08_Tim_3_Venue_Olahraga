<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('pelanggan')) {
            Schema::create('pelanggan', function (Blueprint $table) {
                $table->id();
                $table->string('nama', 100);
                $table->string('email', 100)->unique();
                $table->string('password');
                $table->string('no_telepon', 15)->nullable();
                $table->string('alamat', 255)->nullable();
                $table->string('level_member', 20)->default('Basic');
                $table->string('role', 10)->default('user');
                $table->timestamps();
            });
            return;
        }

        if (! Schema::hasColumn('pelanggan', 'role')) {
            Schema::table('pelanggan', function (Blueprint $table) {
                $table->string('role', 10)->default('user');
            });
        }
        if (! Schema::hasColumn('pelanggan', 'created_at')) {
            Schema::table('pelanggan', function (Blueprint $table) {
                $table->timestamp('created_at')->nullable();
            });
        }
        if (! Schema::hasColumn('pelanggan', 'updated_at')) {
            Schema::table('pelanggan', function (Blueprint $table) {
                $table->timestamp('updated_at')->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('pelanggan', 'role')) {
            Schema::table('pelanggan', function (Blueprint $table) {
                $table->dropColumn('role');
            });
        }
    }
};