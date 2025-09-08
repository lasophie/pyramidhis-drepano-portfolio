<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHospitalisationConsultationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('hospitalisation_consultations', function (Blueprint $table) {
            $table->foreignId('consultation_id')->references('id')->on('consultations')->onDelete('restrict');
            $table->text('motif');
            $table->date('date_sortie_prevue');
            $table->string('heure')->nullable();
            $table->string('day_date_french')->nullable();
            $table->text('histoire_maladie')->nullable();
            $table->text('examen_malade')->nullable();

            $table->foreignId('user_id')->references('id')->on('users')->onDelete('restrict');
            $table->timestamps();
            $table->primary(['consultation_id']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('hospitalisation_consultations');
    }
}
