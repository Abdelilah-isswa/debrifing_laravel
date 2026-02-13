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
        Schema::create('brief_submissions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('brief_id')
                ->constrained('briefs')
                ->cascadeOnDelete();

            $table->foreignId('student_id')
                ->constrained('users')
                ->cascadeOnDelete();
            $table->text('message');
            $table->string('url')->nullable();
            $table->integer('grade')->nullable();
            $table->text('feedback')->nullable();
            $table->enum('status', ['submitted', 'reviewed'])
                ->default('submitted');

            $table->timestamps();
            $table->unique(['brief_id', 'student_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('brief_submissions');
    }
};
