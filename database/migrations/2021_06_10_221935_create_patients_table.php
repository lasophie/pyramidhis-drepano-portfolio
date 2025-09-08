<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePatientsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('patients', function (Blueprint $table) {
            $table->id();
            $table->string('numero_dossier');
            $table->string('ordre');
            $table->string('mois');
            $table->string('annee');
            $table->integer('age_en_mois')->nullable(); //pour hemophilie
            $table->string('numero_identite_nationale')->nullable();
            $table->string('origine_geographique')->nullable();
            $table->string('numero_dossier_source')->nullable();
            $table->string('date_inclusion')->nullable();

            $table->foreignId('type_sdm_id')->nullable()->references('id')->on('type_sdms')->onDelete('set null');
            $table->foreignId('centre_suivi_id')->nullable()->references('id')->on('centre_suivis')->onDelete('set null');


            $table->foreignId('personne_id')->references('id')->on('personnes')->onDelete('restrict');
            $table->foreignId('user_id')->references('id')->on('users')->onDelete('restrict');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('patients');
    }
}
