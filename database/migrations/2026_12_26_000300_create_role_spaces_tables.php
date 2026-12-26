<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'school_name')) {
                $table->string('school_name')->nullable()->after('phone');
            }
        });

        Schema::create('orientation_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('counselor_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            $table->dateTime('scheduled_at');
            $table->string('subject');
            $table->text('notes')->nullable();
            $table->string('status')->default('planned'); // planned, completed, cancelled
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->index(['counselor_id', 'status']);
            $table->index(['student_id', 'scheduled_at']);
        });

        Schema::create('counselor_notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('counselor_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            $table->text('body');
            $table->boolean('visible_to_parent')->default(true);
            $table->timestamps();

            $table->index(['student_id', 'visible_to_parent']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('counselor_notes');
        Schema::dropIfExists('orientation_sessions');

        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'school_name')) {
                $table->dropColumn('school_name');
            }
        });
    }
};
