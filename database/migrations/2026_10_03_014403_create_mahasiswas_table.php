<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mahasiswas', function (Blueprint $table) {
            $table->string('nim', 15)->primary(); 
            $table->string('nama', 100);
            $table->char('jk', 1);
            $table->string('prodi', 100);
            $table->string('no_telp', 20);
            $table->text('alamat');
            $table->timestamps(); 
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mahasiswas');
    }
};