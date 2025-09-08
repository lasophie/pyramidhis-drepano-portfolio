<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInfirmiersTable extends Migration
{
    public function up()
    {
        Schema::create('infirmiers', function (Blueprint $table) { 
            $table->id();
            $table->string('matricule')->unique();
            $table->integer('employer_id')->references('id')->on('employes')->onDelete('restrict');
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
        Schema::dropIfExists('infirmiers');
    }
}
