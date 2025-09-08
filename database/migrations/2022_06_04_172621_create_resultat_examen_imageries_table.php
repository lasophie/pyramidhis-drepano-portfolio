<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateResultatExamenImageriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('resultat_examen_imageries', function (Blueprint $table) {
            $table->foreignId('analyse_radiologique_id')->constrained()->index('ar_ei_id_foreign')->references('id')->on('analyse_radiologiques')->onDelete('restrict');
            $table->foreignId('consultation_id')->references('id')->on('consultations')->onDelete('restrict');
            $table->text('note')->nullable();
            $table->foreignId('user_id')->references('id')->on('users')->onDelete('restrict');
            $table->timestamps();

            $table->primary(['consultation_id', 'analyse_radiologique_id'], 'car_ei_index');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('resultat_examen_imageries');
    }
}
