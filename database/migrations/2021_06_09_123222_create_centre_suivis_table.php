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
        Schema::create('centre_suivis', function (Blueprint $table) {
            $table->id();
            $table->string('nom_centre');
            $table->string('telephone_pr_centre');
            $table->string('telephone_sec_centre');
            $table->timestamps();
            $table->foreignId('user_id')->references('id')->on('users')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('centre_suivis');
    }
};
