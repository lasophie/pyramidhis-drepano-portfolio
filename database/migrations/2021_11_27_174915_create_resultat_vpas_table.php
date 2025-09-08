<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateResultatVpasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('resultat_vpas', function (Blueprint $table) {
            $table->id();
            $table->string('numero_vpa');
            $table->string('type_intervention');
            $table->string('aptitude');
            $table->foreignId('demande_vpa_id')->references('id')->on('demande_vpas')->onDelete('restrict');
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
        Schema::dropIfExists('resultat_vpas');
    }
}
