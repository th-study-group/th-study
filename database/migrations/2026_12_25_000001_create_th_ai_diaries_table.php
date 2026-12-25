<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * AI 다이어리 기본 테이블을 생성한다.
     */
    public function up(): void
    {
        Schema::create('th_ai_diaries', function (Blueprint $table): void {
            $table->bigIncrements('idx');
            $table->unsignedBigInteger('user_idx')->index();
            $table->string('title', 255)->index();
            $table->string('conversation_identifier', 255)->nullable()->index();
            $table->string('topic', 255)->nullable()->index();
            $table->string('category', 100)->nullable()->index();
            $table->text('summary')->nullable();
            $table->unsignedBigInteger('create_user_idx')->index();
            $table->unsignedBigInteger('update_user_idx')->nullable()->index();
            $table->unsignedBigInteger('delete_user_idx')->nullable()->index();
            $table->dateTime('create_datetime')->index();
            $table->dateTime('update_datetime')->nullable();
            $table->dateTime('delete_datetime')->nullable()->index();
        });
    }

    /**
     * AI 다이어리 기본 테이블을 삭제한다.
     */
    public function down(): void
    {
        Schema::dropIfExists('th_ai_diaries');
    }
};
