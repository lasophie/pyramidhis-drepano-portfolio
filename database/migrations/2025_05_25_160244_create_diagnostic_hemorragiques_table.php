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
        Schema::create('diagnostic_hemorragiques', function (Blueprint $table) {

            $table->foreignId('diagnostic_id')->references('id')->on('consultation_diagnostics')->onDelete('cascade');
            $table->foreignId('hemorragie_id')->references('id')->on('type_manifestation_hemoragiques')->onDelete('cascade');

            $table->foreignId('siege_id')->nullable()->references('id')->on('sieges')->onDelete('set null');

            $table->foreignId('user_id')->references('id')->on('users')->onDelete('restrict');
            $table->primary(['diagnostic_id','hemorragie_id']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('diagnostic_hemorragiques');
    }
};
