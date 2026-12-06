<?php

namespace App\Http\Resources\Mcp\Tools;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * 개사전 MCP API 응답 리소스
 */
class DogDictionaryResource extends JsonResource
{
    /**
     * 개사전 정보를 MCP API 응답 배열로 변환한다.
     *
     * @param Request $request 현재 요청
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'dog_dictionary_idx' => $this->idx,
            'term' => $this->term,
            'meaning' => $this->meaning,
            'category' => $this->category,
            'comment' => $this->comment,
            'create_user_idx' => $this->create_user_idx,
            'update_user_idx' => $this->update_user_idx,
            'create_datetime' => $this->create_datetime?->format('Y-m-d H:i:s'),
            'update_datetime' => $this->update_datetime?->format('Y-m-d H:i:s'),
            'notes' => $this->whenLoaded('notes', function () {
                return $this->notes->map(function ($note) {
                    return [
                        'note_idx' => $note->idx,
                        'subject' => $note->subject,
                    ];
                });
            }),
        ];
    }
}
