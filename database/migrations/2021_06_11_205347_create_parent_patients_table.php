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
        Schema::create('parent_patients', function (Blueprint $table) {

            $table->foreignId('personne_id')->references('id')->on('personnes')->onDelete('cascade');
            $table->foreignId('patient_id')->references('id')->on('patients')->onDelete('cascade');

            $table->foreignId('lien_familial_id')->nullable()->references('id')->on('lien_familials')->onDelete('set null');

            $table->foreignId('user_id')->references('id')->on('users')->onDelete('restrict');
            $table->primary(['personne_id','patient_id']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('parent_patients');
    }
};
