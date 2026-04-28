<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('keranjangs', function (Blueprint $table) {
            $table->id();
            $table->string('kd_pelanggan');
            $table->string('kd_obat');
            $table->integer('qty')->default(1);
            $table->timestamps();

            $table->foreign('kd_pelanggan')
                ->references('kd_pelanggan')
                ->on('tabel_pelanggans')
                ->onDelete('cascade');

            $table->foreign('kd_obat')
                ->references('kd_obat')
                ->on('tabel_obats')
                ->onDelete('cascade');

            $table->unique(['kd_pelanggan', 'kd_obat']);
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('keranjangs');
    }
};
