<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStructureSanitairesServicesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('structure_sanitaires_services', function (Blueprint $table) {
            $table->foreignId('structure_sanitaire_id')->constrained()->index('ss_id_foreign')->references('id')->on('structure_sanitaires')->onDelete('restrict');
            $table->foreignId('service_id')->constrained()->index('s_id_foreign')->references('id')->on('services')->onDelete('restrict');
            $table->foreignId('user_id')->references('id')->on('users')->onDelete('restrict');
            $table->timestamps();
            $table->primary(['structure_sanitaire_id','service_id'], 'sss_index');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('structure_sanitaires_services');
    }
}
