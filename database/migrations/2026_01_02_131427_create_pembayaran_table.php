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
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->increments('no_pembayaran');
            $table->unsignedInteger('no_transaksi');
            $table->foreign('no_transaksi')
                    ->references('no_transaksi')
                    ->on('transaksi')
                    ->cascadeOnDelete();
            $table->decimal('total');
            $table->string('id_transaksi');
            $table->string('qr_url');
            $table->enum('status', ['pending', 'success', 'failed']);
            $table->timestamp('paid_at');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};
