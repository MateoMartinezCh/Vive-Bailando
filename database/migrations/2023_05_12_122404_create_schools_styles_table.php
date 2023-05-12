<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Tabla complementaria para controlar
     * los diferentes estilos de baile
     * que son enseñados en las escuelas
     */
    public function up(): void
    {
        Schema::create('schools_styles', function (Blueprint $table) {
            $table->unsignedBigInteger('school_id');
            $table->unsignedBigInteger('style_id');
            $table->timestamps();

            $table->primary(['school_id', 'style_id']);
            $table->foreign('school_id')
                ->references('id')
                ->on('schools')
                ->onDelete('cascade')
                ->onUpdate('cascade');

            $table->foreign('style_id')
                ->references('id')
                ->on('styles')
                ->onDelete('cascade')
                ->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('schools_styles');
    }
};
