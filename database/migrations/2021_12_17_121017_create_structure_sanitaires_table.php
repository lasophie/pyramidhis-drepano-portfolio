<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStructureSanitairesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('structure_sanitaires', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->string('directeur')->nullable();;
            $table->string('adresse')->nullable();;
            $table->string('fax')->nullable();;
            $table->string('telephone')->nullable();;
            $table->foreignId('departement_id')->references('id')->on('departements')->onDelete('restrict')->nullable();;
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
        Schema::dropIfExists('structure_sanitaires');
    }
}
