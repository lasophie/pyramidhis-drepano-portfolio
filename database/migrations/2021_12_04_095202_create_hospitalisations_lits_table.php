<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHospitalisationsLitsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('hospitalisations_lits', function (Blueprint $table) {
            $table->foreignId('lit_id')->references('id')->on('lits')->onDelete('restrict');
            $table->foreignId('hospitalisation_id')->references('id')->on('hospitalisations')->onDelete('restrict');
            $table->string('date_liberation');
            $table->foreignId('major_id')->references('id')->on('majors')->onDelete('restrict');
            $table->foreignId('user_id')->references('id')->on('users')->onDelete('restrict');
            $table->timestamps();
            $table->primary(['lit_id', 'hospitalisation_id'], 'lithops_index');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('hospitalisations_lits');
    }
}
