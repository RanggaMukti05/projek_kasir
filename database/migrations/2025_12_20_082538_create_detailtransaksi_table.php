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
        Schema::create('detailtransaksi', function (Blueprint $table) {
            $table->increments('no_detailtransaksi');

            $table->unsignedInteger('no_transaksi');
            $table->foreign('no_transaksi')
                    ->references('no_transaksi')
                    ->on('transaksi')
                    ->cascadeOnDelete();

            $table->unsignedInteger('kd_menu');
            $table->foreign('kd_menu')
                    ->references('kd_menu')
                    ->on('menu');

            $table->unsignedInteger('qty');
            $table->decimal('harga', 15, 0);
            $table->decimal('subtotal', 15, 0);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detailtransaksi');
    }
};
