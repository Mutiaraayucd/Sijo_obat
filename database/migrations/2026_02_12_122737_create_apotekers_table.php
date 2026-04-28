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
        Schema::create('apotekers', function (Blueprint $table) {

            $table->id();

            // relasi ke tabel users
            $table->unsignedBigInteger('user_id')->unique();

            // data tambahan khusus apoteker (opsional tapi rapi)
            $table->string('nama_apoteker');
            $table->string('no_telepon')->nullable();
            $table->string('alamat')->nullable();

            $table->timestamps();

            $table->foreign('user_id')
                  ->references('id')
                  ->on('users')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('apotekers');
    }
};
