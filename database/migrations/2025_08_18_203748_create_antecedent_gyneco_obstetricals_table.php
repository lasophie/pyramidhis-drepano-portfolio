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
        Schema::create('antecedent_gyneco_obstetricals', function (Blueprint $table) {
            $table->id();
            $table->integer('nb_grossesse')->nullable();
            $table->integer('parite')->nullable();
            $table->integer('nb_enfants_vivants')->nullable();
            $table->integer('nb_enfants_decedes')->nullable();
            $table->integer('nb_fausses_couches')->nullable();
            $table->integer('nb_avortements')->nullable();
            $table->integer('age_menarche')->nullable();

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
        Schema::dropIfExists('antecedent_gyneco_obstetricals');
    }
};
