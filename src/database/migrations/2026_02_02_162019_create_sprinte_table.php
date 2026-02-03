<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void
    {
        Schema::create('sprints', function (Blueprint $table) {

            $table->id();

            $table->string('nom');

            $table->text('description')->nullable();

            $table->integer('duree');

          
            $table->integer('order_chronologique');

         
            $table->unsignedBigInteger('class_id');

            $table->foreign('class_id')
                  ->references('id')
                  ->on('classes')
                  ->onDelete('cascade');

            
            $table->date('start_date');
            $table->date('end_date');

            $table->timestamps();

            
            $table->unique(['class_id', 'order_chronologique']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sprints');
    }
};
