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
        Schema::create('tabel_obats', function (Blueprint $table) {
            
            $table->string('kd_obat')->primary();
            $table->string('nm_obat');
            $table->string('jenis');
            $table->string('satuan');
            $table->integer('harga_beli');
            $table->integer('harga_jual');
            $table->integer('stok');
            $table->string('kd_supplier');
            // foreign key ke supliers
            $table->foreign('kd_supplier')->references('kd_supplier')->on('tabel_supliers')->onDelete('cascade');
            $table->date('tgl_kadaluarsa');
            // kolom status
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');


            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tabel_obats');
    }
};
