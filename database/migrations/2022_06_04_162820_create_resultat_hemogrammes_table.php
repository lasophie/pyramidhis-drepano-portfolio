<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateResultatHemogrammesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('resultat_hemogrammes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('consultation_id')->references('id')->on('consultations')->onDelete('restrict');

            $table->float('hemoglobines',9,2)->nullable();
            $table->float('globules_blancs',9,2)->nullable();
            $table->float('hematocrites',9,2)->nullable();
            $table->float('plaquettes',9,2)->nullable();
            $table->float('neutrophiles',9,2)->nullable();
            $table->string('note')->nullable();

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
        Schema::dropIfExists('resultat_hemogrammes');
    }
}
