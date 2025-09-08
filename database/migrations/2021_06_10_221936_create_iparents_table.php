<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateIparentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('iparents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mere_id')->references('id')->on('personnes')->onDelete('restrict');
            $table->foreignId('pere_id')->references('id')->on('personnes')->onDelete('restrict');
            $table->string('role')->nullable();
            $table->string('profession')->nullable();

            $table->foreignId('patient_id')->references('id')->on('patients')->onDelete('restrict');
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
        Schema::dropIfExists('iparents');
    }
}
