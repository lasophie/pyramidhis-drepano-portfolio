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
        Schema::create('consultation_diagnostics', function (Blueprint $table) {
            $table->id();
            $table->date('date_premiere_consultation')->nullable();
            $table->string('specialiste_premiere_contact')->nullable();
            $table->date('date_consultation_CITH')->nullable();
            $table->date('date_confirmation_diagnostic')->nullable();
            $table->integer('delais_confirmation_diagnostic')->nullable();// en mois
            $table->string('type_maladie_hereditaire')->nullable();
            $table->float('taux_facteur_residuel')->nullable();// en pourcentage
            $table->string('severite_hemophilie')->nullable();
            $table->string('severite_MvW')->nullable();
            $table->date('date_bilan_de_confirmation')->nullable();
            $table->integer('age_au_diagnostic')->nullable();// en mois

            $table->foreignId('circonstance_diagnostic_id')->nullable()->references('id')->on('circonstance_diagnostics')->onDelete('set null');
            $table->string('autre_circonstance_diagnostic')->nullable();
            $table->foreignId('type_manifestation_id')->nullable()->references('id')->on('type_manifestation_hemoragiques')->onDelete('set null');
            $table->foreignId('siege_id')->nullable()->references('id')->on('sieges')->onDelete('set null');

            $table->foreignId('patient_id')->references('id')->on('patients')->onDelete('cascade');
            $table->foreignId('consultation_id')->references('id')->on('consultations')->onDelete('cascade');
            $table->foreignId('user_id')->nullable()->references('id')->on('users')->onDelete('set null');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('consultation_diagnostics');
    }
};
