<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePatientsFamiliauxAntecedentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('patients_familiaux_antecedents', function (Blueprint $table) {
            $table->foreignId('medicaux_antecedent_id')->constrained()->index('maf_id_foreign')->references('id')->on('medicaux_antecedents')->onDelete('restrict');
            $table->foreignId('patient_id')->references('id')->on('patients')->onDelete('restrict');
            $table->text("note")->nullable();
            $table->foreignId('user_id')->references('id')->on('users')->onDelete('restrict');
            $table->timestamps();
            $table->primary(['medicaux_antecedent_id', 'patient_id'], 'fap_index');
        });
    }


    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('patients_familiaux_antecedents');
    }
}
