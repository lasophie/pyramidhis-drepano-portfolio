<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePersonnesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('personnes', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->string('prenom');
            $table->date('date_naissance')->nullable();
            $table->string('lieu_naissance')->nullable();
            $table->integer('age')->nullable();
            $table->integer('sexe')->nullable();
            $table->string('telephone_personnel')->nullable();
            $table->string('telephone_secondaire')->nullable();
            $table->string('email')->nullable();
            $table->string('cni')->nullable();

            $table->foreignId('groupe_sanguin_id')->nullable()->references('id')->on('groupe_sanguins')->onDelete('set null');
            $table->foreignId('nationalite_actuelle_id')->nullable()->references('id')->on('nationalite_actuelles')->onDelete('set null');
            $table->foreignId('profession_id')->nullable()->references('id')->on('professions')->onDelete('set null');
            $table->foreignId('ethnie_id')->nullable()->references('id')->on('ethnies')->onDelete('set null');
            $table->foreignId('situation_matrimoniale_id')->nullable()->references('id')->on('situation_matrimoniales')->onDelete('set null');
            $table->foreignId('regime_matrimoniale_id')->nullable()->references('id')->on('regime_matrimoniales')->onDelete('set null');
            $table->foreignId('adresse_id')->nullable()->references('id')->on('adresses')->onDelete('set null');
            $table->foreignId('scolarite_id')->nullable()->references('id')->on('scolarites')->onDelete('set null');

            $table->foreignId('user_id')->nullable()->references('id')->on('users')->onDelete('set null');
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
        Schema::dropIfExists('personnes');
    }
}
