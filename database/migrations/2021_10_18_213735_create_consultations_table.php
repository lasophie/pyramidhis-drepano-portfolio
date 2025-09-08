<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateConsultationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('consultations', function (Blueprint $table) {
            $table->id();
            $table->time('heure');
            $table->date('date');
            $table->tinyInteger('fait')->nullable();
            $table->string('autre_circonstance_diagnostic')->nullable();
            //$table->foreignId('medecin_id')->nullable()->references('id')->on('medecins')->onDelete('cascade');
            $table->foreignId('medecin_id')->nullable()->references('id')->on('users')->onDelete('cascade');
            $table->foreignId('admission_id')->nullable()->references('id')->on('admissions')->onDelete('cascade');
            $table->foreignId('circonstance_diagnostic_id')->nullable()->references('id')->on('circonstance_diagnostics')->onDelete('cascade');
            $table->foreignId('user_id')->references('id')->on('users')->onDelete('cascade');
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
        Schema::dropIfExists('consultations');
    }
}
