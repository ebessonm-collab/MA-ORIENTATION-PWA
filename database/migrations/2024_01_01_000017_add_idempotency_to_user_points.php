<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('user_points', function (Blueprint $table) {
            $table->string('reference_type')->nullable()->after('reason'); // experience, quiz, etc.
            $table->unsignedBigInteger('reference_id')->nullable()->after('reference_type');
            $table->unique(['user_id', 'reference_type', 'reference_id'], 'user_points_unique_event');
        });
    }

    public function down(): void
    {
        Schema::table('user_points', function (Blueprint $table) {
            $table->dropUnique('user_points_unique_event');
            $table->dropColumn(['reference_type', 'reference_id']);
        });
    }
};
