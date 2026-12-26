<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('parent_student_links', function (Blueprint $table) {
            $table->string('status')->default('en_attente')->after('student_id'); // en_attente, validee, refusee, revoquee
            $table->timestamp('requested_at')->nullable();
            $table->timestamp('validated_at')->nullable();
            $table->foreignId('validated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('rejection_reason')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('parent_student_links', function (Blueprint $table) {
            $table->dropForeign(['validated_by']);
            $table->dropColumn(['status', 'requested_at', 'validated_at', 'validated_by', 'rejection_reason']);
        });
    }
};
