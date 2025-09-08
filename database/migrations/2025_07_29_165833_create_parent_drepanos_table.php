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
        Schema::create('parent_drepanos', function (Blueprint $table) {
            $table->id();
            $table->string('observations')->nullable();
            $table->foreignId('patient_id')->constrained()->onDelete('cascade');
            $table->foreignId('personne_id')->constrained()->onDelete('cascade');
            $table->foreignId('lien_familial_id')->nullable()->constrained('lien_familials')->onDelete('set null');
            $table->foreignId('type_sdm_id')->nullable()->constrained('type_sdms')->onDelete('set null');

            //$table->foreignId('lien_familials_id')->nullable()->constrained()->onDelete('set null');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('parent_drepanos');
    }
};
