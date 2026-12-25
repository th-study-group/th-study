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
        Schema::create('ai_diaries', function (Blueprint $table): void {
            $table->comment('사용자별 AI 다이어리 기본 정보를 저장하는 테이블');
            $table->bigIncrements('idx')->comment('PK');
            $table->unsignedBigInteger('user_idx')->comment('다이어리 소유 사용자 IDX')->index();
            $table->string('title', 255)->comment('AI 다이어리 제목')->index();
            $table->string('conversation_identifier', 255)->nullable()->comment('대화 식별자')->index();
            $table->string('topic', 255)->nullable()->comment('다이어리 주제')->index();
            $table->string('category', 100)->nullable()->comment('다이어리 분류')->index();
            $table->text('summary')->nullable()->comment('다이어리 요약');
            $table->unsignedBigInteger('create_user_idx')->comment('등록자 IDX')->index();
            $table->unsignedBigInteger('update_user_idx')->nullable()->comment('수정자 IDX')->index();
            $table->unsignedBigInteger('delete_user_idx')->nullable()->comment('삭제자 IDX')->index();
            $table->dateTime('create_datetime')->comment('등록시각')->index();
            $table->dateTime('update_datetime')->nullable()->comment('수정시각');
            $table->dateTime('delete_datetime')->nullable()->comment('삭제시각')->index();
        });
    }

    /**
     * AI 다이어리 기본 테이블을 삭제한다.
     */
    public function down(): void
    {
        Schema::dropIfExists('ai_diaries');
    }
};
