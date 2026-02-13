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
        Schema::create('brief_submission_competence', function (Blueprint $table) {
            $table->id();

            $table->foreignId('brief_submission_id')
                  ->constrained('brief_submissions')
                  ->cascadeOnDelete();

            $table->foreignId('competence_id')
                  ->constrained('competences')
                  ->cascadeOnDelete();

            $table->integer('level')->nullable(); // the grade/level for this competence

            $table->timestamps();

            $table->unique(['brief_submission_id', 'competence_id']); // one grade per competence per submission
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('brief_submission_competence');
    }
};
