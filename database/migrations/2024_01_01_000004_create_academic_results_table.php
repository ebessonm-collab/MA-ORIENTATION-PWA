<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('academic_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('academic_year');
            $table->string('level');
            $table->string('series_code');
            $table->unsignedTinyInteger('trimester');
            $table->decimal('average', 5, 2)->nullable();
            $table->decimal('total_coefficients', 5, 1)->nullable();
            $table->string('status')->default('draft');
            $table->timestamps();

            $table->unique(['user_id', 'academic_year', 'trimester', 'level', 'series_code'], 'unique_bulletin');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('academic_results');
    }
};
