<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('establishments', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('city')->nullable();
            $table->string('type')->nullable(); // Lycée, Université, Grande École, Centre de formation
            $table->string('region')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('establishment_programs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('establishment_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('level')->nullable(); // Bac+2, Bac+3, Bac+5...
            $table->decimal('min_average', 4, 2)->nullable();
            $table->string('series_required')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('establishment_programs');
        Schema::dropIfExists('establishments');
    }
};
