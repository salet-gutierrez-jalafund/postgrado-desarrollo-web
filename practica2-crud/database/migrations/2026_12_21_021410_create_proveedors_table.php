<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('proveedores', function (Blueprint $table) {
            $table->id();
            $table->string('codigo', 10)->unique();
            $table->string('nombre', 150);
            $table->enum('tipo', ['bienes', 'servicios']);
            $table->string('contacto', 100);
            $table->string('email', 120);
            $table->string('telefono', 20);
            $table->boolean('activo')->default(true);
            $table->foreignId('empresa_id')
                  ->constrained('empresas')
                  ->restrictOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('proveedores');
    }
};