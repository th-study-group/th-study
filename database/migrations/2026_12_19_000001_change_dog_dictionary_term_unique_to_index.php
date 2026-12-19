<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('dog_dictionaries', function (Blueprint $table): void {
            $table->dropUnique('dog_dictionaries_term_unique');
            $table->index('term', 'dog_dictionaries_term_index');
        });
    }

    public function down(): void
    {
        Schema::table('dog_dictionaries', function (Blueprint $table): void {
            $table->dropIndex('dog_dictionaries_term_index');
            $table->unique('term', 'dog_dictionaries_term_unique');
        });
    }
};
