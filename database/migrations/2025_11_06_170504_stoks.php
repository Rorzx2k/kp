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
        Schema::create('stoks', function(Blueprint $table){
            $table->id();
            $table->foreignId('obat_id')->constrained('obats')->onDelete('cascade');
            $table->string('kode_batch')->unique();
            $table->enum('satuan', ['strip', 'botol', 'tube', 'box', 'sachet']);
            $table->integer('jumlah')->default(0);
            $table->date('tanggal_masuk');
            $table->date('tanggal_kadaluwarsa');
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
