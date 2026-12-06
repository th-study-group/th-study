<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dog_dictionary_note_map', function (Blueprint $table) {
            $table->unsignedBigInteger('dog_dictionary_idx');
            $table->unsignedBigInteger('note_idx');
            $table->primary(['dog_dictionary_idx', 'note_idx']);
            $table->index('note_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dog_dictionary_note_map');
    }
};
