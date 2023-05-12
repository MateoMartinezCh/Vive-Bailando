<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Tabla complementaria para controlar
     * los diferentes estilos en los cuales
     * están basados los diferentes eventos
     */
    public function up(): void
    {
        Schema::create('styles_events', function (Blueprint $table) {
            $table->unsignedBigInteger('style_id');
            $table->unsignedBigInteger('event_id');
            $table->timestamps();

            $table->primary(['style_id', 'event_id']);
            $table->foreign('style_id')
                ->references('id')
                ->on('styles')
                ->onDelete('cascade')
                ->onUpdate('cascade');

            $table->foreign('event_id')
                ->references('id')
                ->on('events')
                ->onDelete('cascade')
                ->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('styles_events');
    }
};
