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
        Schema::create('examen_radios', function (Blueprint $table) {
            $table->id();
            $table->string('nom_radio')->nullable();
            $table->string('siege_radio')->nullable();
            $table->date('date_radio')->nullable();
            $table->string('resultat_radio')->nullable();
            $table->string('conclusion_radio')->nullable();


            $table->foreignId('consultation_id')->references('id')->on('consultations')->onDelete('restrict')->nullable();
            $table->foreignId('user_id')->references('id')->on('users')->onDelete('restrict');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('examen_radios');
    }
};
