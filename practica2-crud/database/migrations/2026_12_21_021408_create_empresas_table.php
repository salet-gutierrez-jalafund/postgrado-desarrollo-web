<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('empresas', function (Blueprint $table) {
            $table->id();
            $table->string('nit', 20)->unique();
            $table->string('razon_social', 150);
            $table->string('rubro', 80);
            $table->string('email', 120);
            $table->string('telefono', 20);
            $table->string('direccion', 200);
            $table->string('sitio_web', 150)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('empresas');
    }
};