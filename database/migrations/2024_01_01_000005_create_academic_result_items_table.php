<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('academic_result_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('academic_result_id')->constrained()->cascadeOnDelete();
            $table->foreignId('subject_id')->constrained()->cascadeOnDelete();
            $table->decimal('coefficient', 4, 1);
            $table->decimal('grade', 5, 2);
            $table->decimal('points', 6, 2);
            $table->timestamps();

            $table->unique(['academic_result_id', 'subject_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('academic_result_items');
    }
};
