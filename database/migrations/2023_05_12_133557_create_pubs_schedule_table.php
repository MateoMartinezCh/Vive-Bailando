<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Tabla complementaria para controlar
     * el horario de apertura y cierre
     * para cada día de la semana
     */
    public function up(): void
    {
        Schema::create('pubs_schedule', function (Blueprint $table) {
            $table->unsignedBigInteger('pub_id');
            $table->enum('day_of_week', ['Mo', 'Tu', 'We', 'Th', 'Fr', 'Sa', 'Su']);
            $table->time('opening_time');
            $table->time('closing_time');
            $table->timestamps();
            
            $table->primary(['pub_id','day_of_week']);
            $table->foreign('pub_id')
                ->references('id')
                ->on('pubs')
                ->onDelete('cascade')
                ->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pubs_schedule');
    }
};
