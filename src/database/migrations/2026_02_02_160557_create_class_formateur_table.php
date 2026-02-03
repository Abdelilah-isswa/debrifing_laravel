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
         Schema::create('class_formateurs', function (Blueprint $table) {

            
            $table->id();

            $table->unsignedBigInteger('class_id');
            $table->unsignedBigInteger('formateur_id');

            $table->foreign('class_id')
                  ->references('id')
                  ->on('classes')
                  ->onDelete('cascade');

            $table->foreign('formateur_id')
                  ->references('id')
                  ->on('users')
                  ->onDelete('cascade');

            $table->unique(['class_id', 'formateur_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('class_formateur');
    }
};
