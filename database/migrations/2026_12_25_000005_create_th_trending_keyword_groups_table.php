<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * 실시간 키워드 조사 기본 테이블을 생성한다.
     */
    public function up(): void
    {
        Schema::create('trending_keyword_groups', function (Blueprint $table): void {
            $table->comment('실시간 키워드 조사별 기본 정보를 저장하는 테이블');
            $table->bigIncrements('idx')->comment('PK');
            $table->unsignedBigInteger('user_idx')->comment('조사 소유 사용자 IDX')->index();
            $table->date('research_date')->comment('키워드 조사 일자')->index();
            $table->string('title', 255)->comment('키워드 조사 제목')->index();
            $table->string('category', 100)->nullable()->comment('조사 분류')->index();
            $table->text('summary')->nullable()->comment('조사 요약');
            $table->text('opinion')->nullable()->comment('조사 의견');
            $table->unsignedBigInteger('create_user_idx')->comment('등록자 IDX')->index();
            $table->unsignedBigInteger('update_user_idx')->nullable()->comment('수정자 IDX')->index();
            $table->unsignedBigInteger('delete_user_idx')->nullable()->comment('삭제자 IDX')->index();
            $table->dateTime('create_datetime')->comment('등록시각')->index();
            $table->dateTime('update_datetime')->nullable()->comment('수정시각');
            $table->dateTime('delete_datetime')->nullable()->comment('삭제시각')->index();
        });
    }

    /**
     * 실시간 키워드 조사 기본 테이블을 삭제한다.
     */
    public function down(): void
    {
        Schema::dropIfExists('trending_keyword_groups');
    }
};
