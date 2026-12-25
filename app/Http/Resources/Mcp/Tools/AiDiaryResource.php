<?php

namespace App\Http\Resources\Mcp\Tools;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * AI 다이어리 기본 정보의 MCP API 응답 리소스
 */
class AiDiaryResource extends JsonResource
{
    /**
     * AI 다이어리 기본 정보를 MCP API 응답 배열로 변환한다.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'ai_diary_idx' => $this->idx,
            'title' => $this->title,
            'conversation_identifier' => $this->conversation_identifier,
            'topic' => $this->topic,
            'category' => $this->category,
            'summary' => $this->summary,
            'create_user_idx' => $this->create_user_idx,
            'update_user_idx' => $this->update_user_idx,
            // DATETIME 형식은 유지하고 애플리케이션 시간대로 변환한다.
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
