<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateConstantesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('constantes', function (Blueprint $table) {
            $table->id();
            $table->float('poids',2,2)->nullable();
            $table->float('taille',2,2)->nullable();
            $table->float('temperature',2,2)->nullable();
            $table->integer('pression_arterielle_max')->nullable();
            $table->integer('pression_arterielle_min')->nullable();
            $table->integer('pouls')->nullable();
            $table->integer('frequence_respiratoire')->nullable();
            $table->float('glycemie_capillaire',2,2)->nullable();
            $table->foreignId('consultation_id')->references('id')->on('consultations')->onDelete('cascade')->nullable();
            $table->foreignId('infirmier_id')->references('id')->on('users')->onDelete('restrict');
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
        Schema::dropIfExists('constantes');
    }
}
