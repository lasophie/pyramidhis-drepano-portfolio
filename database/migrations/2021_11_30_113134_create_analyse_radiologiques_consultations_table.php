<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAnalyseRadiologiquesConsultationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('analyse_radiologiques_consultations', function (Blueprint $table) {
            $table->foreignId('analyse_radiologique_id')->constrained()->index('ar_id_foreign')->references('id')->on('analyse_radiologiques')->onDelete('restrict');
            $table->foreignId('consultation_id')->references('id')->on('consultations')->onDelete('restrict');
            $table->foreignId('user_id')->references('id')->on('users')->onDelete('restrict');
            $table->timestamps();

            $table->primary(['consultation_id', 'analyse_radiologique_id'], 'car_index');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('analyse_radiologiques_consultations');
    }
}
