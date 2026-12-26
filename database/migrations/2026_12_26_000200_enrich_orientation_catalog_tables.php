<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('establishments', function (Blueprint $table) {
            if (! Schema::hasColumn('establishments', 'acronym')) {
                $table->string('acronym')->nullable()->after('name');
            }
            if (! Schema::hasColumn('establishments', 'website')) {
                $table->string('website')->nullable()->after('description');
            }
        });

        Schema::table('establishment_programs', function (Blueprint $table) {
            if (! Schema::hasColumn('establishment_programs', 'domain')) {
                $table->string('domain')->nullable()->after('level');
            }
        });

        Schema::table('careers', function (Blueprint $table) {
            if (! Schema::hasColumn('careers', 'series_recommended')) {
                $table->string('series_recommended')->nullable()->after('level_required');
            }
            if (! Schema::hasColumn('careers', 'skills')) {
                $table->text('skills')->nullable()->after('series_recommended');
            }
            if (! Schema::hasColumn('careers', 'outlook')) {
                $table->text('outlook')->nullable()->after('skills');
            }
        });

        Schema::table('training_programs', function (Blueprint $table) {
            if (! Schema::hasColumn('training_programs', 'establishment_id')) {
                $table->foreignId('establishment_id')->nullable()->after('id')->constrained()->nullOnDelete();
            }
            if (! Schema::hasColumn('training_programs', 'domain')) {
                $table->string('domain')->nullable()->after('type');
            }
            if (! Schema::hasColumn('training_programs', 'level')) {
                $table->string('level')->nullable()->after('domain');
            }
            if (! Schema::hasColumn('training_programs', 'series_required')) {
                $table->string('series_required')->nullable()->after('level');
            }
        });
    }

    public function down(): void
    {
        Schema::table('training_programs', function (Blueprint $table) {
            if (Schema::hasColumn('training_programs', 'establishment_id')) {
                $table->dropConstrainedForeignId('establishment_id');
            }
            foreach (['domain', 'level', 'series_required'] as $column) {
                if (Schema::hasColumn('training_programs', $column)) {
                    $table->dropColumn($column);
                }
            }
        });

        Schema::table('careers', function (Blueprint $table) {
            foreach (['series_recommended', 'skills', 'outlook'] as $column) {
                if (Schema::hasColumn('careers', $column)) {
                    $table->dropColumn($column);
                }
            }
        });

        Schema::table('establishment_programs', function (Blueprint $table) {
            if (Schema::hasColumn('establishment_programs', 'domain')) {
                $table->dropColumn('domain');
            }
        });

        Schema::table('establishments', function (Blueprint $table) {
            foreach (['acronym', 'website'] as $column) {
                if (Schema::hasColumn('establishments', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
