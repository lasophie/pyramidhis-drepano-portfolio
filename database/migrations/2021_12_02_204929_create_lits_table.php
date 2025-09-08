<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLitsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('lits', function (Blueprint $table) {
            $table->id();
            $table->string('numero');
            $table->string('marque');
            $table->string('model');
            $table->string('serie');
            $table->string('description');
            $table->string('etat');
            $table->string('disponibilite');
            $table->string('date_acquisition');
            $table->string('date_derniere_maintenance');
            $table->string('nombre_fois_maintenance');
            $table->foreignId('salle_id')->references('id')->on('salles')->onDelete('restrict');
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
        Schema::dropIfExists('lits');
    }
}
