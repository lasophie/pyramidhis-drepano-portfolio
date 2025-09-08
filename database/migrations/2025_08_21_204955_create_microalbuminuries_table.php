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
        Schema::create('microalbuminuries', function (Blueprint $table) {
            $table->id();
            $table->date('date_microalbuminurie')->nullable();
            $table->float('uree')->nullable();
            $table->float('creatine')->nullable();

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
        Schema::dropIfExists('microalbuminuries');
    }
};
