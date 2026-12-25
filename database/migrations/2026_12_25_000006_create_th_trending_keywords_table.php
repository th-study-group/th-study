<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * 실시간 키워드 상세 테이블을 생성한다.
     */
    public function up(): void
    {
        Schema::create('trending_keywords', function (Blueprint $table): void {
            $table->comment('실시간 키워드별 추천 및 작성 정보를 저장하는 테이블');
            $table->bigIncrements('idx')->comment('PK');
            $table->unsignedBigInteger('keyword_group_idx')->comment('실시간 키워드 조사 그룹 IDX')->index();
            $table->unsignedBigInteger('user_idx')->comment('키워드 소유 사용자 IDX')->index();
            $table->string('keyword', 255)->comment('조사 키워드')->index();
            $table->string('category', 100)->nullable()->comment('키워드 분류')->index();
            $table->string('recommended_title', 255)->nullable()->comment('추천 콘텐츠 제목');
            $table->unsignedInteger('recommended_rank')->nullable()->comment('추천 순위')->index();
            $table->string('recommended_platform', 50)->nullable()->comment('추천 게시 플랫폼')->index();
            $table->string('expected_traffic', 50)->nullable()->comment('예상 유입 규모');
            $table->string('revenue_potential', 50)->nullable()->comment('예상 수익 잠재력');
            $table->decimal('recommendation_score', 5, 2)->nullable()->comment('추천 점수');
            $table->text('selection_reason')->nullable()->comment('키워드 선정 이유');
            $table->longText('core_content')->nullable()->comment('콘텐츠 핵심 내용');
            $table->text('writing_direction')->nullable()->comment('콘텐츠 작성 방향');
            $table->string('traffic_type', 100)->nullable()->comment('예상 유입 유형');
            $table->text('source_info')->nullable()->comment('키워드 출처 정보');
            $table->unsignedInteger('publication_priority')->nullable()->comment('콘텐츠 발행 우선순위')->index();
            $table->text('comment')->nullable()->comment('키워드 관련 추가 코멘트');
            $table->tinyInteger('use_flag')->default(0)->comment('사용 여부: 0 미사용, 1 사용')->index();
            $table->unsignedBigInteger('create_user_idx')->comment('등록자 IDX')->index();
            $table->unsignedBigInteger('update_user_idx')->nullable()->comment('수정자 IDX')->index();
            $table->unsignedBigInteger('delete_user_idx')->nullable()->comment('삭제자 IDX')->index();
            $table->dateTime('create_datetime')->comment('등록시각')->index();
            $table->dateTime('update_datetime')->nullable()->comment('수정시각');
            $table->dateTime('delete_datetime')->nullable()->comment('삭제시각')->index();
        });
    }

    /**
     * 실시간 키워드 상세 테이블을 삭제한다.
     */
    public function down(): void
    {
        Schema::dropIfExists('trending_keywords');
    }
};
