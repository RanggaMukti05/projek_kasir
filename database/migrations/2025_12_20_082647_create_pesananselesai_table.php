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
        Schema::create('pesananselesai', function (Blueprint $table) {
            $table->increments('no_pesananselesai');
            $table->unsignedInteger('no_transaksi');
            $table->foreign('no_transaksi')
                    ->references('no_transaksi')
                    ->on('transaksi')
                    ->cascadeOnDelete();

            $table->unsignedInteger('id_admin');
            $table->foreign('id_admin')
                    ->references('id_admin')
                    ->on('admin');
            $table->timestamp('tanggal_selesai');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pesananselesai');
    }
};
