<?php

namespace App\Http\Resources\Mcp\Tools;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * 실시간 키워드 상세 결과의 MCP API 응답 리소스
 */
class TrendingKeywordResource extends JsonResource
{
    /**
     * 실시간 키워드 상세 정보를 MCP API 응답 배열로 변환한다.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'trending_keyword_idx' => $this->idx,
            'keyword_group_idx' => $this->keyword_group_idx,
            'user_idx' => $this->user_idx,
            'keyword' => $this->keyword,
            'category' => $this->category,
            'recommended_title' => $this->recommended_title,
            'recommended_rank' => $this->recommended_rank,
            'recommended_platform' => $this->recommended_platform,
            'expected_traffic' => $this->expected_traffic,
            'revenue_potential' => $this->revenue_potential,
            'recommendation_score' => $this->recommendation_score,
            'selection_reason' => $this->selection_reason,
            'core_content' => $this->core_content,
            'writing_direction' => $this->writing_direction,
            'traffic_type' => $this->traffic_type,
            'source_info' => $this->source_info,
            'publication_priority' => $this->publication_priority,
            'comment' => $this->comment,
            'use_flag' => $this->use_flag,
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
