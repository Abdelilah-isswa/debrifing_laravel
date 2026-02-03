<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up()
{
    Schema::create('brief_competence', function (Blueprint $table) {
        $table->id();

       
        $table->foreignId('brief_id')
              ->constrained('briefs')
              ->cascadeOnDelete();

       
        $table->foreignId('competence_id')
              ->constrained('competences')
              ->cascadeOnDelete();

        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('brief_competence');
    }
};
