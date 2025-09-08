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
        Schema::create('hemogrammes', function (Blueprint $table) {
            $table->id();
            $table->date('date_hemogramme')->nullable();
            $table->float('hb')->nullable();
            $table->float('ccmh')->nullable();
            $table->float('tcmh')->nullable();
            $table->float('gr')->nullable();
            $table->float('gb')->nullable();
            $table->float('pnnva')->nullable();
            $table->float('pnn')->nullable();
            $table->float('vgm')->nullable();
            $table->float('taux_reticylocytes')->nullable();
            $table->float('pl')->nullable();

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
        Schema::dropIfExists('hemogrammes');
    }
};
