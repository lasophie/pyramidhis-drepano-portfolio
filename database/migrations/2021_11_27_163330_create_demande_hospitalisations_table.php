<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDemandeHospitalisationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('demande_hospitalisations', function (Blueprint $table) {
            $table->id();
            $table->text('motif')->nullable();
            $table->date('date_demande');
            $table->date('date_sortie_prevue');
            $table->tinyInteger('acceptation_demande')->nullable();
            $table->foreignId('major_id')->nullable()->references('id')->on('majors')->onDelete('restrict');
            $table->foreignId('consultation_id')->references('id')->on('consultations')->onDelete('restrict');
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
        Schema::dropIfExists('demande_hospitalisations');
    }
}
