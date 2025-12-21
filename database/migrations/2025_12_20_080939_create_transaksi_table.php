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
        Schema::create('transaksi', function (Blueprint $table) {
            $table->increments('no_transaksi');
            $table->string('nama_pemesan');
            $table->unsignedInteger('no_pesanan');
            $table->timestamp('tanggal');
            $table->enum('tipe_pesanan', ['dine_in', 'take_away']);
            $table->decimal('total', 15, 0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksi');
    }
};
