<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInstrumentauxTraitementsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('instrumentaux_traitements', function (Blueprint $table) {
            $table->id();
            $table->string('endoscopie_interventionnelle');
            $table->string('radiologie_interventionnelle');
            $table->string('cardiologie_interventionnelle');
            $table->string('autres_interventions');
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
        Schema::dropIfExists('instrumentaux_traitements');
    }
}
