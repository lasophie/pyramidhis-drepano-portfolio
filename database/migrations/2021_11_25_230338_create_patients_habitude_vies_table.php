<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePatientsHabitudeViesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('patients_habitude_vies', function (Blueprint $table) {

            $table->foreignId('habitude_vie_id')->constrained()->index('hv_id_foreign')->references('id')->on('habitude_vies')->onDelete('restrict');
            $table->foreignId('patient_id')->references('id')->on('patients')->onDelete('restrict');

            $table->tinyInteger('confirmation')->nullable();
            $table->date('date_debut')->nullable();
            $table->date('date_arret')->nullable();
            $table->integer('nbpaquets')->nullable();
            $table->text('note_autres')->nullable();

            $table->foreignId('user_id')->references('id')->on('users')->onDelete('restrict');
            $table->timestamps();

            $table->primary(['patient_id', 'habitude_vie_id'], 'pha_index');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('patients_habitude_vies');
    }
}
