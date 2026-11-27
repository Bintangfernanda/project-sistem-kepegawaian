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
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->string('nip', 30)->unique();
            $table->string('nama', 120);
            $table->string('email', 150)->unique();
            $table->string('telepon', 30)->nullable();
            $table->string('jabatan', 100);
            $table->string('departemen', 80);
            $table->string('status_kepegawaian', 30)->default('Tetap');
            $table->date('tanggal_masuk');
            $table->unsignedBigInteger('gaji_pokok_default')->default(0);
            $table->unsignedBigInteger('tunjangan_default')->default(0);
            $table->text('alamat')->nullable();
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
