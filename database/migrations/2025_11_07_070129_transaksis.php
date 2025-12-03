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
        Schema::create('transaksis', function(Blueprint $table){
            $table->id();
            $table->string('kode_transaksi');
            $table->date('tanggal_transaksi');
            $table->decimal('total_harga', 12, 2);
            $table->enum('metode_pembayaran', ['cash','qris']);
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
