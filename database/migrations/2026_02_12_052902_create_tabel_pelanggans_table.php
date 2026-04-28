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
        Schema::create('tabel_pelanggans', function (Blueprint $table) {
            
            $table->string('kd_pelanggan')->primary();
            $table->string('nm_pelanggan');
            $table->text('alamat');
            $table->string('kota');
            $table->string('telpon');
            $table->unsignedBigInteger(('id_user'));
            $table->foreign('id_user')->references('id')->on('users')->onDelete('cascade');
            

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tabel_pelanggans');
    }
};
