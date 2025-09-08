<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDecesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('deces', function (Blueprint $table) {
            $table->id();
            $table->string('date');
            $table->string('heure');
            $table->string('age');
            $table->string('lieu');
            $table->string('circonstances');
            $table->string('note');
            $table->foreignId('user_id')->references('id')->on('users')->onDelete('restrict');
            $table->foreignId('patient_id')->references('id')->on('patients')->onDelete('restrict');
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
        Schema::dropIfExists('deces');
    }
}
