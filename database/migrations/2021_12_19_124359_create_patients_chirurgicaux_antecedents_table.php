<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePatientsChirurgicauxAntecedentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('patients_chirurgicaux_antecedents', function (Blueprint $table) {

            $table->foreignId('chirurgicaux_antecedent_id')->constrained()->index('cha_id_foreign')->references('id')->on('chirurgicaux_antecedents')->onDelete('restrict');

            $table->foreignId('patient_id')->references('id')->on('patients')->onDelete('restrict');
            $table->text("note");
            $table->foreignId('user_id')->references('id')->on('users')->onDelete('restrict');
            $table->timestamps();
            $table->primary(['chirurgicaux_antecedent_id', 'patient_id'], 'chap_index');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('patients_chirurgicaux_antecedents');
    }
}
