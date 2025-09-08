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
        Schema::create('electrophoreses', function (Blueprint $table) {
            $table->id();
            $table->date('date_electrophorese')->nullable();
            $table->float('hbs')->nullable();
            $table->float('hbc')->nullable();
            $table->float('hba1')->nullable();
            $table->float('hba2')->nullable();
            $table->float('hbf')->nullable();
            $table->string('conclusion_electrophorese')->nullable();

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
        Schema::dropIfExists('electrophoreses');
    }
};
