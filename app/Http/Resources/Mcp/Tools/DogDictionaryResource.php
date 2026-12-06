<?php

namespace App\Http\Resources\Mcp\Tools;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DogDictionaryResource extends JsonResource
{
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
