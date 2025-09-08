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
        Schema::create('antecedent_medical_personnels', function (Blueprint $table) {
            $table->id();
            $table->date('date_diagnostic')->nullable();
            $table->year('annee_diagnostic')->nullable();
            $table->integer('age_diagnostic')->nullable();
            $table->boolean('preuve')->default(false);
            $table->foreignId('patient_id')->constrained('patients')->onDelete('cascade');
            $table->foreignId('maladie_id')->references('id')->on('maladies')->onDelete('restrict');

            $table->foreignId('user_id')->references('id')->on('users')->onDelete('restrict');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('antecedent_medical_personnels');
    }
};
