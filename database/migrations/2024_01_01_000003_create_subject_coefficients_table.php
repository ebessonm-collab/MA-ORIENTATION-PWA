<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subject_coefficients', function (Blueprint $table) {
            $table->id();
            $table->foreignId('series_id')->constrained()->cascadeOnDelete();
            $table->foreignId('subject_id')->constrained()->cascadeOnDelete();
            $table->string('level', 20);
            $table->decimal('coefficient', 4, 1);
            $table->boolean('is_optional')->default(false);
            $table->timestamps();

            $table->unique(['series_id', 'subject_id', 'level'], 'unique_coefficient');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subject_coefficients');
    }
};
