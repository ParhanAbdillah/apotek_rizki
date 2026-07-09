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
        Schema::create('penjualans', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_invoice')->unique();
            $table->string('nama_pasien')->nullable();
            $table->string('nama_dokter')->nullable();
            $table->enum('tipe_pasien', ['Umum', 'Medis']);
            $table->string('metode_pembayaran')->default('Cash');
            $table->integer('total_harga');
            $table->integer('nominal_bayar');
            $table->integer('kembalian');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penjualans');
    }
};
