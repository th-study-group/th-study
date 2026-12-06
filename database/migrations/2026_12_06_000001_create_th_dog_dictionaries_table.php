<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dog_dictionaries', function (Blueprint $table) {
            $table->bigIncrements('idx');
            $table->string('term', 100);
            $table->string('meaning', 255);
            $table->string('category', 50)->nullable();
            $table->text('comment')->nullable();
            $table->unsignedBigInteger('create_user_idx');
            $table->unsignedBigInteger('update_user_idx')->nullable();
            $table->unsignedBigInteger('delete_user_idx')->nullable();
            $table->dateTime('create_datetime');
            $table->dateTime('update_datetime')->nullable();
            $table->dateTime('delete_datetime')->nullable();
            $table->unique('term');
            $table->index('category');
            $table->index('create_user_idx');
            $table->index(['term', 'delete_datetime']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dog_dictionaries');
    }
};
