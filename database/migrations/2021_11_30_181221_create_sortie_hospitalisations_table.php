<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSortieHospitalisationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sortie_hospitalisations', function (Blueprint $table) {
            $table->id();
            $table->datetime('date_sortie');
            $table->string('resume_medical');
            $table->string('motif_sortie');
            $table->foreignId('hospitalisaton_id')->references('id')->on('hospitalisations')->onDelete('restrict');
            $table->foreignId('medecin_id')->references('id')->on('medecins')->onDelete('restrict');
            $table->integer('approbation_sortie');
            $table->foreignId('major_id')->references('id')->on('majors')->onDelete('restrict');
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
        Schema::dropIfExists('sortie_hospitalisations');
    }
}
