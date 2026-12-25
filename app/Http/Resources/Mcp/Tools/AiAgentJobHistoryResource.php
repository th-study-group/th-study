<?php

namespace App\Http\Resources\Mcp\Tools;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * AI 작업 이력의 MCP API 응답 Resource입니다.
 *
 * 작업 대상, 작업 유형, 요청 AI, 변경 전·후 데이터와 요청자 정보를
 * MCP 응답에서 일관된 필드명으로 제공합니다.
 */
class AiAgentJobHistoryResource extends JsonResource
{
    /**
     * AI 작업 이력 Model을 MCP 응답 배열로 변환합니다.
     *
     * JSON 컬럼은 배열 상태를 유지하고, 생성 일시는 API에서 사용하는
     * 날짜·시간 형식으로 변환합니다.
     *
     * @param Request $request 현재 HTTP 요청
     * @return array<string, mixed> MCP API 응답 데이터
     */
    public function toArray(Request $request): array
    {
        return [
            'history_idx' => $this->idx,
            'target_table' => $this->target_table,
            'target_identifier' => $this->target_identifier,
            'job_type' => $this->job_type,
            'agent_name' => $this->agent_name,
            'before_data' => $this->before_data,
            'after_data' => $this->after_data,
            'job_reason' => $this->job_reason,
            'request_user_idx' => $this->request_user_idx,
            'create_datetime' => $this->create_datetime?->format('Y-m-d H:i:s'),
        ];
    }
}
