<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTransfertsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('transferts', function (Blueprint $table) {
            $table->id();
            $table->string('motif');
            $table->string('date');
            $table->foreignId('consultation_id')->references('id')->on('consultations')->onDelete('restrict');
            $table->foreignId('medecin_id')->references('id')->on('medecins')->onDelete('restrict');
            $table->foreignId('structure_sanitaire_id')->references('id')->on('structure_sanitaires')->onDelete('restrict');
            $table->foreignId('service_id')->references('id')->on('services')->onDelete('restrict');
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
        Schema::dropIfExists('transferts');
    }
}
