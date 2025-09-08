<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAdmissionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('admissions', function (Blueprint $table) {
            $table->id();
            $table->string('motif')->nullable();
            $table->string('duree_evolution_signes')->nullable();
            $table->date('date');
            $table->string('heure');
            $table->foreignId('type_consultation_id')->nullable()->references('id')->on('type_consultations')->onDelete('cascade');//->onDelete('cascade');

            $table->foreignId('service_id')->nullable()->references('id')->on('services')->onDelete('cascade');//->onDelete('cascade');
            $table->foreignId('type_admission_id')->nullable()->references('id')->on('type_admissions')->onDelete('cascade');//->onDelete('cascade');

            $table->foreignId('patient_id')->references('id')->on('patients')->onDelete('cascade');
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
        Schema::dropIfExists('admissions');
    }
}
