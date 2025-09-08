<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('antecedent_saignement_personels', function (Blueprint $table) {
            $table->id();
            $table->boolean('saignement_anterieur')->default(false)->nullable();
            $table->string('type_1ere_saignement')->nullable();
            $table->integer('age_1ere_saignement')->nullable(); //en mois
            $table->integer('age_1ere_saignement_articulaire')->nullable(); //en mois

            $table->foreignId('patient_id')->nullable()->references('id')->on('patients')->onDelete('cascade');
            $table->foreignId('consultation_id')->references('id')->on('consultations')->onDelete('cascade');

            $table->foreignId('user_id')->references('id')->on('users')->onDelete('restrict');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('antecedent_saignement_personels');
    }
};
