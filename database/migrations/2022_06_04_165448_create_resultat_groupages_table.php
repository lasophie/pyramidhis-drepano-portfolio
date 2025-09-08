<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateResultatGroupagesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('resultat_groupages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('consultation_id')->references('id')->on('consultations')->onDelete('restrict');

            $table->string('groupe_rhesus')->nullable();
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
        Schema::dropIfExists('resultat_groupages');
    }
}
