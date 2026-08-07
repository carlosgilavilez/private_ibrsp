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
        Schema::create('files', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Nombre original del archivo para mostrar
            $table->string('path')->unique(); // Ruta única en el disco de almacenamiento
            $table->string('mime_type'); // ej: 'image/jpeg', 'application/pdf'
            $table->unsignedBigInteger('size'); // Tamaño en bytes
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // El usuario que subió el archivo
            $table->text('description')->nullable(); // Una descripción opcional
            $table->timestamps(); // Campos created_at y updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('files');
    }
};
