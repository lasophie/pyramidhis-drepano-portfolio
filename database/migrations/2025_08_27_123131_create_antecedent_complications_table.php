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
        Schema::create('antecedent_complications', function (Blueprint $table) {
            $table->id();
            $table->date('date_complication')->nullable();
            $table->foreignId('consultation_id')->references('id')->on('consultations')->onDelete('restrict')->nullable();
            $table->foreignId('complication_id')->references('id')->on('complications')->onDelete('restrict');

            $table->foreignId('user_id')->references('id')->on('users')->onDelete('restrict');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('antecedent_complications');
    }
};
