<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAnalyseBiologiquesConsultationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('analyse_biologiques_consultations', function (Blueprint $table) {
            $table->foreignId('analyse_biologique_id')->constrained()->index('ab_id_foreign')->references('id')->on('analyse_biologiques')->onDelete('restrict');
            $table->foreignId('consultation_id')->references('id')->on('consultations')->onDelete('restrict');
            $table->foreignId('user_id')->references('id')->on('users')->onDelete('restrict');
            $table->timestamps();
            $table->primary(['consultation_id', 'analyse_biologique_id'], 'cab_index');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('analyse_biologiques_consultations');
    }
}
