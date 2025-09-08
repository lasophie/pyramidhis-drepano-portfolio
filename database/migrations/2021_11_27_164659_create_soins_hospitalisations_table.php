<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSoinsHospitalisationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('soins_hospitalisations', function (Blueprint $table) {
            $table->id();
            $table->string('voie_administration');
            $table->string('frequence');
            $table->date('date_debut_application');
            $table->string('dosage');
            $table->string('motif');
            $table->string('note');
            $table->integer('duree');
            $table->integer('application');
            $table->foreignId('hospitalisation_id')->references('id')->on('hospitalisations')->onDelete('restrict');
            $table->foreignId('medicament_id')->references('id')->on('medicaments')->onDelete('restrict');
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
        Schema::dropIfExists('soins_hospitalisations');
    }
}
