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
        if (Schema::hasColumn('users', 'role')) {
            // Kolom role udah ada, tinggal ubah enum + default-nya
            Schema::table('users', function (Blueprint $table) {
                $table->enum('role', ['admin', 'mahasiswa'])->default('mahasiswa')->change();
            });
        } else {
            // Belum ada, bikin baru
            Schema::table('users', function (Blueprint $table) {
                $table->enum('role', ['admin', 'mahasiswa'])->default('mahasiswa')->after('password');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin'])->default('admin')->change();
        });
    }
};