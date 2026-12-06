<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('ai_agent_job_histories')) {
            if (Schema::hasColumn('ai_agent_job_histories', 'create_user_idx')
                && ! Schema::hasColumn('ai_agent_job_histories', 'request_user_idx')) {
                Schema::table('ai_agent_job_histories', function (Blueprint $table): void {
                    $table->renameColumn('create_user_idx', 'request_user_idx');
                });
            }
        }

        if (Schema::hasTable('dog_dictionaries')
            && ! $this->hasUniqueTermIndex()) {
            Schema::table('dog_dictionaries', function (Blueprint $table): void {
                $table->unique('term', 'dog_dictionaries_term_unique');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('dog_dictionaries')) {
            Schema::table('dog_dictionaries', function (Blueprint $table): void {
                $table->dropUnique('dog_dictionaries_term_unique');
            });
        }

        if (Schema::hasTable('ai_agent_job_histories')
            && Schema::hasColumn('ai_agent_job_histories', 'request_user_idx')
            && ! Schema::hasColumn('ai_agent_job_histories', 'create_user_idx')) {
            Schema::table('ai_agent_job_histories', function (Blueprint $table): void {
                $table->renameColumn('request_user_idx', 'create_user_idx');
            });
        }
    }

    private function hasUniqueTermIndex(): bool
    {
        $indexes = Schema::getIndexes('dog_dictionaries');

        return collect($indexes)->contains(
            fn (array $index): bool => $index['unique'] && $index['columns'] === ['term']
        );
    }
};
