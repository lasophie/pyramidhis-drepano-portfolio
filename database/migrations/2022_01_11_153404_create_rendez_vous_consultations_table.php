<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRendezVousConsultationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('rendez_vous_consultations', function (Blueprint $table) {
            $table->foreignId('consultation_id')->references('id')->on('consultations')->onDelete('restrict');
            $table->text('motif');
            $table->foreignId('rendezvous_delai_id')->nullable();
            $table->tinyInteger('vue')->nullable();
            $table->date('date')->nullable();
            $table->string('heure')->nullable();
            $table->string('day_date_french')->nullable();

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
        Schema::dropIfExists('rendez_vous_consultations');
    }
}
