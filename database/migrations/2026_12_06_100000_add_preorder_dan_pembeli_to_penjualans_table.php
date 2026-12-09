<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('penjualans', function (Blueprint $table) {
            // pembeli yang punya akun (hanya terisi untuk penjualan hasil pre-order)
            $table->foreignId('pembeli_id')->nullable()->after('user_id')
                  ->constrained('users')->nullOnDelete();

            // pre-order asal penjualan ini; unique supaya satu pre-order hanya tercatat satu kali
            $table->foreignId('preorder_id')->nullable()->unique()->after('pembeli_id')
                  ->constrained('preorder')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('penjualans', function (Blueprint $table) {
            $table->dropConstrainedForeignId('preorder_id');
            $table->dropConstrainedForeignId('pembeli_id');
        });
    }
};
