<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMedicamentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('medicaments', function (Blueprint $table) {
            $table->id();
            $table->string("designation");
            $table->string("indication_therapeutique")->nullable();
            $table->string("mise_en_garde")->nullable();
            $table->string("adresse_fabriquant")->nullable();
            $table->string("composition")->nullable();
            $table->string("excipient_notoire")->nullable();
            $table->string("voie_administration")->nullable();
            $table->string("description")->nullable();
            $table->integer("tarif")->nullable();
            $table->string("image")->nullable();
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
        Schema::dropIfExists('medicaments');
    }
}
