<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTransfertConsultationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('transfert_consultations', function (Blueprint $table) {
            $table->foreignId('consultation_id')->references('id')->on('consultations')->onDelete('restrict');
            $table->text('motif');
            $table->date('date');
            $table->string('heure');
            $table->foreignId('structure_sanitaire_id')->references('id')->on('structure_sanitaires')->onDelete('restrict');
            $table->foreignId('service_id')->references('id')->on('services')->onDelete('restrict');

            $table->string('day_date_french')->nullable();

            $table->foreignId('user_id')->references('id')->on('users')->onDelete('restrict');
            $table->timestamps();
            $table->primary(['consultation_id']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('transfert_consultations');
    }
}
