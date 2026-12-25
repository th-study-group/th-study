<?php

namespace App\Services\Api;

use App\Models\AiDiary;
use App\Models\AiDiaryDetail;
use App\Repositories\Api\AiDiaryRepository;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * AI 다이어리 MCP API 서비스
 *
 * AI 다이어리와 상세 대화 기록의 조회 및 등록을 처리한다.
 */
class AiDiaryService
{
    /**
     * AI 다이어리 서비스에 필요한 의존성을 주입받는다.
     */
    public function __construct(
        private readonly AiDiaryRepository $aiDiaryRepository
    ) {
    }

    /**
     * 인증 사용자의 AI 다이어리 목록을 조회한다.
     *
     * @param array $data 검색 및 페이지네이션 조건
     * @return LengthAwarePaginator
     */
    public function getAiDiaries(array $data): LengthAwarePaginator
    {
        $diaries = $this->aiDiaryRepository->paginateAiDiaries($data, (int) Auth::id());

        Log::info('[AiDiary][MCP] 다이어리 목록 조회 완료', [
            'user_idx' => Auth::id(),
            'parameters' => $data,
            'count' => $diaries->count(),
        ]);

        return $diaries;
    }

    /**
     * 인증 사용자의 AI 다이어리 상세 목록을 조회한다.
     *
     * @param array $data 검색 및 페이지네이션 조건
     * @return LengthAwarePaginator
     */
    public function getAiDiaryDetails(array $data): LengthAwarePaginator
    {
        $details = $this->aiDiaryRepository->paginateAiDiaryDetails($data, (int) Auth::id());

        Log::info('[AiDiary][MCP] 다이어리 상세 목록 조회 완료', [
            'user_idx' => Auth::id(),
            'parameters' => $data,
            'count' => $details->count(),
        ]);

        return $details;
    }

    /**
     * AI 다이어리 기본 정보를 등록한다.
     *
     * @param array $data AI 다이어리 정보
     * @return AiDiary
     */
    public function createDiary(array $data): AiDiary
    {
        $userIdx = (int) Auth::id();

        return DB::transaction(function () use ($data, $userIdx) {
            $diary = AiDiary::create([
                'user_idx' => $userIdx,
                'title' => $data['title'],
                'conversation_identifier' => $data['conversation_identifier'] ?? null,
                'topic' => $data['topic'] ?? null,
                'category' => $data['category'] ?? null,
                'summary' => $data['summary'] ?? null,
                'create_user_idx' => $userIdx,
            ]);

            Log::info('[AiDiary][MCP] 다이어리 등록 완료', [
                'diary_idx' => $diary->idx,
                'user_idx' => $userIdx,
            ]);

            return $diary;
        });
    }

    /**
     * AI 다이어리 상세 기록을 등록한다.
     *
     * @param array $data AI 다이어리 상세 정보
     * @return AiDiaryDetail
     */
    public function createDetail(array $data): AiDiaryDetail
    {
        $userIdx = (int) Auth::id();

        return DB::transaction(function () use ($data, $userIdx) {
            $diary = AiDiary::query()
                ->where('idx', $data['diary_idx'])
                ->where('user_idx', $userIdx)
                ->firstOrFail();

            $detail = AiDiaryDetail::create([
                'diary_idx' => $diary->idx,
                'conversation_date' => $data['conversation_date'],
                'title' => $data['title'],
                'summary' => $data['summary'] ?? null,
                'ideas' => $data['ideas'] ?? null,
                'decisions' => $data['decisions'] ?? null,
                'result' => $data['result'] ?? null,
                'next_plan' => $data['next_plan'] ?? null,
                'agent_name' => $data['agent_name'],
                'create_user_idx' => $userIdx,
            ]);

            Log::info('[AiDiary][MCP] 다이어리 상세 등록 완료', [
                'diary_idx' => $diary->idx,
                'diary_detail_idx' => $detail->idx,
                'user_idx' => $userIdx,
            ]);

            return $detail;
        });
    }
}
