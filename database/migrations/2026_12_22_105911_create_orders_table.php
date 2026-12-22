<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users');
            $table->foreignId('umkm_id')->constrained('umkm');
            $table->enum('metode_ambil', ['ambil_sendiri', 'antar']);
            $table->text('alamat_kirim')->nullable();
            $table->integer('ongkir')->default(0);
            $table->integer('total_harga');
            $table->enum('status_pesanan', ['menunggu_bayar', 'diproses', 'siap_diambil', 'dikirim', 'selesai', 'dibatalkan'])->default('menunggu_bayar');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('orders');
    }
};
