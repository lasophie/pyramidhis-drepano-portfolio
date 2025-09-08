<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBandelettesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bandelettes', function (Blueprint $table) {
            $table->id();
            $table->string('albumine')->nullable();
            $table->string('sucre')->nullable();
            $table->string('corps_cetonique')->nullable();
            $table->foreignId('consultation_id')->references('id')->on('consultations')->onDelete('cascade');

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
        Schema::dropIfExists('bandelettes');
    }
}
