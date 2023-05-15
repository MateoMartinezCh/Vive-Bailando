<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Tabla complementaria para controlar
     * los usuarios que actuan en eventos
     * la cual contiene todos los detalles
     * del ticket
     */
    public function up(): void
    {
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['Full Pass', 'Night Pass']);
            $table->string('description');
            $table->decimal('price');
            $table->time('date_of_purchase');
            $table->time('expires_at');
            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
