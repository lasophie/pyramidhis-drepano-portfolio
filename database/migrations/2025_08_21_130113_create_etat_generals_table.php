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
        Schema::create('etat_generals', function (Blueprint $table) {
            $table->id();
            $table->boolean('paleur')->default(false);
            $table->boolean('icteur')->default(false);
            $table->boolean('cvo')->default(false);
            $table->boolean('fievre')->default(false);
            $table->boolean('splenomegalie')->default(false);
            $table->boolean('hepatomegalie')->default(false);

            $table->foreignId('consultation_id')->references('id')->on('consultations')->onDelete('restrict')->nullable();
            $table->foreignId('user_id')->references('id')->on('users')->onDelete('restrict');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('etat_generals');
    }
};
