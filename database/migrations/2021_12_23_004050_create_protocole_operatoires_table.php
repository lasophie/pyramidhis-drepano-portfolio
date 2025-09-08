<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProtocoleOperatoiresTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('protocole_operatoires', function (Blueprint $table) {
            $table->id();
            $table->string('anesthesiste');
            $table->string('indication');
            $table->string('compte_rendu');
            $table->string('soins_post_operatoire');
            $table->string('date');
            $table->string('heure');
            $table->string('check_list');
            $table->string('aides_operateurs');
            $table->string('complications');
            $table->foreignId('resultat_vpa_id')->references('id')->on('resultat_vpas')->onDelete('restrict');
            $table->foreignId('medecin_id')->references('id')->on('medecins')->onDelete('restrict');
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
        Schema::dropIfExists('protocole_operatoires');
    }
}
