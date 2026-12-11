<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('dog_dictionaries', function (Blueprint $table): void {
            $table->comment('개사전 명칭과 의미를 저장하는 테이블');
            $table->bigIncrements('idx')->comment('PK')->change();
            $table->string('term', 100)->comment('개사전 변환 대상 명칭')->change();
            $table->string('meaning', 255)->comment('개사전 변환 결과 또는 의미')->change();
            $table->string('category', 50)->nullable()->comment('자유 입력 카테고리')->change();
            $table->text('comment')->nullable()->comment('상세 코멘트')->change();
            $table->unsignedBigInteger('create_user_idx')->comment('등록자 IDX')->change();
            $table->unsignedBigInteger('update_user_idx')->nullable()->comment('수정자 IDX')->change();
            $table->unsignedBigInteger('delete_user_idx')->nullable()->comment('삭제자 IDX')->change();
            $table->dateTime('create_datetime')->comment('등록시각')->change();
            $table->dateTime('update_datetime')->nullable()->comment('수정시각')->change();
            $table->dateTime('delete_datetime')->nullable()->comment('삭제시각')->change();
        });

        Schema::table('dog_dictionary_note_map', function (Blueprint $table): void {
            $table->comment('개사전과 노트의 다대다 연결 테이블');
            $table->unsignedBigInteger('dog_dictionary_idx')->comment('개사전 IDX')->change();
            $table->unsignedBigInteger('note_idx')->comment('노트 IDX')->change();
        });

        Schema::table('ai_agent_job_histories', function (Blueprint $table): void {
            $table->comment('AI 작업 감사 이력 테이블');
            $table->bigIncrements('idx')->comment('PK')->change();
            $table->string('target_table', 64)->comment('작업 대상 테이블명')->change();
            $table->json('target_identifier')->comment('작업 대상 식별자 JSON')->change();
            $table->string('job_type', 30)->comment('AI 작업 유형')->change();
            $table->string('agent_name', 20)->nullable()->comment('실행 AI 에이전트명')->change();
            $table->json('before_data')->nullable()->comment('작업 전 데이터 JSON')->change();
            $table->json('after_data')->nullable()->comment('작업 후 데이터 JSON')->change();
            $table->text('job_reason')->nullable()->comment('작업 사유')->change();
            $table->unsignedBigInteger('request_user_idx')->nullable()->comment('작업 요청 사용자 IDX')->change();
            $table->dateTime('create_datetime')->comment('이력 생성시각')->change();
        });
    }

    public function down(): void
    {
        // 컬럼 설명만 변경하는 보정 Migration이므로 데이터 구조는 되돌리지 않는다.
    }
};
