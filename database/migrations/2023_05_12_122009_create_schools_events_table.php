<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Tabla complementaria para controlar
     * las escuelas que actuan en eventos
     */
    public function up(): void
    {
        Schema::create('schools_events', function (Blueprint $table) {
            $table->unsignedBigInteger('school_id');
            $table->unsignedBigInteger('event_id');
            $table->string('group_name');
            $table->timestamps();

            $table->primary(['school_id', 'event_id']);
            $table->foreign('school_id')
                ->references('id')
                ->on('schools')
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
        Schema::dropIfExists('schools_events');
    }
};
