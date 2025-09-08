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
        Schema::create('antecedent_hospitalisations', function (Blueprint $table) {
            $table->id();
            $table->integer('nb_hospitalisation')->nullable();
            $table->date('date_derniere_hospitalisation')->nullable();
            $table->string('note_antecedent_hospitalisation')->nullable();
            $table->foreignId('patient_id')->constrained('patients')->onDelete('cascade');

            $table->foreignId('user_id')->references('id')->on('users')->onDelete('restrict');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('antecedent_hospitalisations');
    }
};
