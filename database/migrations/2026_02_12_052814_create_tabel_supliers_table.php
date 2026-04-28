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
        Schema::create('tabel_supliers', function (Blueprint $table) {

            $table->string('kd_supplier')->primary();
            $table->string('nm_supplier');
            $table->text('alamat');
            $table->string('kota');
            $table->string('telpon');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tabel_supliers');
    }
};
