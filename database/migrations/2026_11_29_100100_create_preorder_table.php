<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('preorder', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 30)->nullable()->unique();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->date('tanggal_pesan');
            $table->text('alamat_antar');
            $table->date('tanggal_antar');
            $table->time('jam_antar');
            $table->text('catatan')->nullable();
            // diajukan | disetujui | ditolak | diantar
            $table->string('status', 20)->default('diajukan');
            // transfer | qris | cod
            $table->string('metode_bayar', 20);
            $table->string('bukti_bayar')->nullable();
            // belum_bayar | menunggu_verifikasi | lunas | ditolak
            $table->string('status_bayar', 20)->default('belum_bayar');
            $table->unsignedInteger('total')->default(0);
            $table->text('catatan_admin')->nullable();
            $table->foreignId('diproses_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('diproses_pada')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('preorder');
    }
};
