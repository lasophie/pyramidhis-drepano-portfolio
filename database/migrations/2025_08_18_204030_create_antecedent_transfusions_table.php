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
        Schema::create('antecedent_transfusions', function (Blueprint $table) {
            $table->id();
            $table->integer('nb_transfusion')->nullable();
            $table->date('date_derniere_transfusion')->nullable();
            $table->boolean('transfusion_globules_rouges')->default(false);
            $table->boolean('transfusion_plasma')->default(false);
            $table->boolean('transfusion_plaquettes')->default(false);
            $table->boolean('transfusion_sang_total')->default(false);
            $table->boolean('transfusion_cryoprecipite')->default(false);
            $table->string('note_antecedent_transfusion')->nullable();
            $table->foreignId('patient_id')->constrained('patients')->onDelete('cascade');

            $table->foreignId('user_id')->references('id')->on('users')->onDelete('restrict');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('antecedent_transfusions');
    }
};
