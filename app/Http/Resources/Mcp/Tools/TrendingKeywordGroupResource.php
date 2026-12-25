<?php

namespace App\Http\Resources\Mcp\Tools;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * 실시간 키워드 조사 그룹의 MCP API 응답 리소스
 */
class TrendingKeywordGroupResource extends JsonResource
{
    /**
     * 실시간 키워드 조사 그룹 정보를 MCP API 응답 배열로 변환한다.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'trending_keyword_group_idx' => $this->idx,
            // 기존 클라이언트 호환을 위해 그룹 IDX alias를 유지한다.
            'trending_keyword_idx' => $this->idx,
            'user_idx' => $this->user_idx,
            'research_date' => $this->research_date?->format('Y-m-d'),
            'title' => $this->title,
            'category' => $this->category,
            'summary' => $this->summary,
            'opinion' => $this->opinion,
            'create_user_idx' => $this->create_user_idx,
            'update_user_idx' => $this->update_user_idx,
            'delete_user_idx' => $this->delete_user_idx,
            'create_datetime' => $this->create_datetime?->copy()
                ->setTimezone(config('app.timezone'))
                ->format('Y-m-d H:i:s'),
            'update_datetime' => $this->update_datetime?->copy()
                ->setTimezone(config('app.timezone'))
                ->format('Y-m-d H:i:s'),
            'delete_datetime' => $this->delete_datetime?->copy()
                ->setTimezone(config('app.timezone'))
                ->format('Y-m-d H:i:s'),
        ];
    }
}
