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
     * que suenan en los pubs
     */
    public function up(): void
    {
        Schema::create('pubs_styles', function (Blueprint $table) {
            $table->unsignedBigInteger('pub_id');
            $table->unsignedBigInteger('style_id');
            $table->timestamps();

            $table->primary(['pub_id', 'style_id']);
            $table->foreign('pub_id')
                ->references('id')
                ->on('pubs')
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
        Schema::dropIfExists('pubs_styles');
    }
};
