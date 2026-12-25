<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * 플랫폼별 포스팅 이력 테이블을 생성한다.
     */
    public function up(): void
    {
        Schema::create('blog_publications', function (Blueprint $table): void {
            $table->comment('플랫폼별 블로그 발행 콘텐츠와 상태를 저장하는 테이블');
            $table->bigIncrements('idx')->comment('PK');
            $table->unsignedBigInteger('user_idx')->comment('콘텐츠 소유 사용자 IDX')->index();
            $table->string('platform', 50)->comment('게시 플랫폼')->index();
            $table->string('title', 255)->comment('게시 콘텐츠 제목')->index();
            $table->longText('content')->comment('게시 콘텐츠 본문');
            $table->string('category', 100)->nullable()->comment('콘텐츠 분류')->index();
            $table->string('primary_keyword', 255)->nullable()->comment('주요 키워드')->index();
            $table->text('writing_direction')->nullable()->comment('콘텐츠 작성 방향');
            $table->unsignedBigInteger('trending_keyword_idx')->nullable()->comment('연결된 실시간 키워드 IDX')->index();
            $table->unsignedBigInteger('diary_detail_idx')->nullable()->comment('연결된 AI 다이어리 상세 IDX')->index();
            $table->unsignedBigInteger('note_idx')->nullable()->comment('연결된 노트 IDX')->index();
            $table->dateTime('written_datetime')->nullable()->comment('콘텐츠 작성시각')->index();
            $table->dateTime('published_datetime')->nullable()->comment('콘텐츠 발행시각')->index();
            $table->unsignedBigInteger('create_user_idx')->comment('등록자 IDX')->index();
            $table->unsignedBigInteger('update_user_idx')->nullable()->comment('수정자 IDX')->index();
            $table->unsignedBigInteger('delete_user_idx')->nullable()->comment('삭제자 IDX')->index();
            $table->dateTime('create_datetime')->comment('등록시각')->index();
            $table->dateTime('update_datetime')->nullable()->comment('수정시각');
            $table->dateTime('delete_datetime')->nullable()->comment('삭제시각')->index();
        });
    }

    /**
     * 플랫폼별 포스팅 이력 테이블을 삭제한다.
     */
    public function down(): void
    {
        Schema::dropIfExists('blog_publications');
    }
};
