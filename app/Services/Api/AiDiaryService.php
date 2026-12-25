<?php

namespace App\Services\Api;

use App\Models\AiDiary;
use App\Models\AiDiaryDetail;
use App\Models\AiAgentJobHistory;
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
     * 인증 사용자의 AI 일기 관련 작업 이력을 조회합니다.
     *
     * @param array $data 조회 조건 및 페이지 정보
     * @return LengthAwarePaginator
     */
    public function getHistories(array $data): LengthAwarePaginator
    {
        return $this->aiDiaryRepository->paginateHistories($data, (int) Auth::id());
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
            $diary = $this->aiDiaryRepository->createDiary([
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

            $this->writeHistory('create', 'th_ai_diaries', $diary->idx, null, $diary->toArray(), $data);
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
            $diary = $this->aiDiaryRepository->findDiaryByUser(
                (int) $data['diary_idx'],
                $userIdx
            );

            $detail = $this->aiDiaryRepository->createDetail([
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

            $this->writeHistory('create', 'th_ai_diary_details', $detail->idx, null, $detail->toArray(), $data);
            return $detail;
        });
    }

    /**
     * AI 일기 기본 기록을 수정하고 작업 이력을 저장합니다.
     *
     * @param array $data 수정 요청 데이터
     * @return AiDiary 수정된 AI 일기
     */
    public function updateDiary(array $data): AiDiary
    {
        $userIdx = (int) Auth::id();
        return DB::transaction(function () use ($data, $userIdx): AiDiary {
            $diary = $this->aiDiaryRepository->findDiaryByUser((int) $data['idx'], $userIdx);
            $before = $diary->toArray();
            $diary = $this->aiDiaryRepository->updateDiary($diary, array_merge(
                array_intersect_key($data, array_flip(['title', 'conversation_identifier', 'topic', 'category', 'summary'])),
                ['update_user_idx' => $userIdx]
            ));
            $this->writeHistory('update', 'th_ai_diaries', $diary->idx, $before, $diary->toArray(), $data);
            return $diary;
        });
    }

    /**
     * AI 일기 기본 기록을 Soft Delete하고 작업 이력을 저장합니다.
     *
     * @param array $data 삭제 요청 데이터
     * @return AiDiary 삭제된 AI 일기
     */
    public function deleteDiary(array $data): AiDiary
    {
        $userIdx = (int) Auth::id();
        return DB::transaction(function () use ($data, $userIdx): AiDiary {
            $diary = $this->aiDiaryRepository->findDiaryByUser((int) $data['idx'], $userIdx);
            $before = $diary->toArray();
            $diary = $this->aiDiaryRepository->deleteDiary($diary, $userIdx);
            $this->writeHistory('delete', 'th_ai_diaries', $diary->idx, $before, $diary->toArray(), $data);
            return $diary;
        });
    }

    /**
     * AI 일기 상세 기록을 수정하고 작업 이력을 저장합니다.
     *
     * @param array $data 수정 요청 데이터
     * @return AiDiaryDetail 수정된 상세 기록
     */
    public function updateDetail(array $data): AiDiaryDetail
    {
        $userIdx = (int) Auth::id();
        return DB::transaction(function () use ($data, $userIdx): AiDiaryDetail {
            $detail = $this->aiDiaryRepository->findDetailByUser((int) $data['idx'], $userIdx);
            $before = $detail->toArray();
            $detail = $this->aiDiaryRepository->updateDetail($detail, array_merge(
                array_intersect_key($data, array_flip(['conversation_date', 'title', 'summary', 'ideas', 'decisions', 'result', 'next_plan', 'agent_name'])),
                ['update_user_idx' => $userIdx]
            ));
            $this->writeHistory('update', 'th_ai_diary_details', $detail->idx, $before, $detail->toArray(), $data);
            return $detail;
        });
    }

    /**
     * AI 일기 상세 기록을 Soft Delete하고 작업 이력을 저장합니다.
     *
     * @param array $data 삭제 요청 데이터
     * @return AiDiaryDetail 삭제된 상세 기록
     */
    public function deleteDetail(array $data): AiDiaryDetail
    {
        $userIdx = (int) Auth::id();
        return DB::transaction(function () use ($data, $userIdx): AiDiaryDetail {
            $detail = $this->aiDiaryRepository->findDetailByUserForDelete((int) $data['idx'], $userIdx);
            $before = $detail->toArray();
            $detail = $this->aiDiaryRepository->deleteDetail($detail, $userIdx);
            $this->writeHistory('delete', 'th_ai_diary_details', $detail->idx, $before, $detail->toArray(), $data);
            return $detail;
        });
    }

    /**
     * AI 일기 상세 기록에 개사전 또는 노트를 연결합니다.
     *
     * @param array $data 매핑 요청 데이터
     * @return AiDiaryDetail 매핑된 상세 기록
     */
    public function map(array $data): AiDiaryDetail
    {
        return $this->changeMapping($data, false);
    }

    /**
     * AI 일기 상세 기록의 개사전 또는 노트 연결을 해제합니다.
     *
     * @param array $data 매핑 해제 요청 데이터
     * @return AiDiaryDetail 매핑이 해제된 상세 기록
     */
    public function unmap(array $data): AiDiaryDetail
    {
        return $this->changeMapping($data, true);
    }

    /**
     * AI 일기 상세 매핑과 해제의 공통 트랜잭션을 처리합니다.
     *
     * @param array $data 매핑 요청 데이터
     * @param bool $detach 연결 해제 여부
     * @return AiDiaryDetail 변경된 상세 기록
     */
    private function changeMapping(array $data, bool $detach): AiDiaryDetail
    {
        $userIdx = (int) Auth::id();
        return DB::transaction(function () use ($data, $detach, $userIdx): AiDiaryDetail {
            $detail = $this->aiDiaryRepository->findDetailByUser((int) $data['diary_detail_idx'], $userIdx);
            $before = $detail->load(['dogDictionaries', 'notes'])->toArray();
            if (isset($data['dog_dictionary_idx'])) {
                $detach
                    ? $this->aiDiaryRepository->detachDictionary($detail, (int) $data['dog_dictionary_idx'])
                    : $this->aiDiaryRepository->syncDictionary($detail, (int) $data['dog_dictionary_idx']);
            } else {
                $relationType = $data['relation_type'] ?? 'reference';
                $detach
                    ? $this->aiDiaryRepository->detachNote($detail, (int) $data['note_idx'], $relationType)
                    : $this->aiDiaryRepository->syncNote($detail, (int) $data['note_idx'], $relationType);
            }
            $detail->load(['dogDictionaries', 'notes']);
            $this->writeHistory($detach ? 'unmap' : 'map', 'th_ai_diary_details', $detail->idx, $before, $detail->toArray(), $data);
            return $detail;
        });
    }

    /**
     * AI 작업 이력을 저장합니다.
     *
     * @param string $type 작업 유형
     * @param string $table 대상 테이블
     * @param int $idx 대상 레코드 IDX
     * @param array|null $before 변경 전 데이터
     * @param array $after 변경 후 데이터
     * @param array $request 요청 데이터
     */
    private function writeHistory(string $type, string $table, int $idx, ?array $before, array $after, array $request): void
    {
        AiAgentJobHistory::create([
            'target_table' => $table,
            'target_identifier' => ['idx' => $idx],
            'job_type' => $type,
            'agent_name' => $request['agent_name'] ?? null,
            'before_data' => $before,
            'after_data' => $after,
            'job_reason' => $request['job_reason'] ?? null,
            'request_user_idx' => (int) Auth::id(),
            'create_datetime' => now(),
        ]);
    }
}
