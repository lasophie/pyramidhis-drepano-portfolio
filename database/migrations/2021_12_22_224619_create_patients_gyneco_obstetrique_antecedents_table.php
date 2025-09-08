<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePatientsGynecoObstetriqueAntecedentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('patients_gyneco_obstetrique_antecedents', function (Blueprint $table) {
            $table->foreignId('gyneco_obstetrique_antecedent_id')->constrained()->index('goa_id_foreign')->references('id')->on('gyneco_obstetrique_antecedents')->onDelete('restrict');
            $table->foreignId('patient_id')->references('id')->on('patients')->onDelete('restrict');

            $table->tinyInteger('confirmation')->nullable();
            $table->integer('duree')->nullable();
            $table->tinyInteger('regularite')->nullable();
            $table->tinyInteger('dysmenorrhee')->nullable();
            $table->string('note')->nullable();

            $table->foreignId('user_id')->references('id')->on('users')->onDelete('restrict');
            $table->timestamps();
            $table->primary(['gyneco_obstetrique_antecedent_id','patient_id'], 'goap_index');
        });
    }



    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('patients_gyneco_obstetrique_antecedents');
    }
}
