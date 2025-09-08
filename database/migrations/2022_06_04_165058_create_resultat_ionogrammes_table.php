<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateResultatIonogrammesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('resultat_ionogrammes', function (Blueprint $table) {

            $table->id();
            $table->foreignId('consultation_id')->references('id')->on('consultations')->onDelete('restrict');

            $table->float('val_na',9,2)->nullable();
            $table->float('val_k',9,2)->nullable();
            $table->float('val_cl',9,2)->nullable();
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
        Schema::dropIfExists('resultat_ionogrammes');
    }
}
