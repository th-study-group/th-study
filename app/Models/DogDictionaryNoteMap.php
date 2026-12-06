<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DogDictionaryNoteMap extends Model
{
    protected $table = 'dog_dictionary_note_map';

    public $timestamps = false;

    public $incrementing = false;

    protected $primaryKey = null;

    protected function setKeysForSaveQuery($query)
    {
        return $query->where('dog_dictionary_idx', $this->dog_dictionary_idx)
            ->where('note_idx', $this->note_idx);
    }

    public function dogDictionary(): BelongsTo
    {
        return $this->belongsTo(DogDictionary::class, 'dog_dictionary_idx', 'idx');
    }

    public function note(): BelongsTo
    {
        return $this->belongsTo(Note::class, 'note_idx', 'idx');
    }
}
