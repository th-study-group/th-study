<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DogDictionary extends Base
{
    protected $table = 'dog_dictionaries';

    protected $fillable = [
        'term',
        'meaning',
        'category',
        'comment',
        'create_user_idx',
    ];

    protected $casts = [
        'create_datetime' => 'datetime',
        'update_datetime' => 'datetime',
        'delete_datetime' => 'datetime',
    ];

    public function noteMaps(): HasMany
    {
        return $this->hasMany(DogDictionaryNoteMap::class, 'dog_dictionary_idx', 'idx');
    }

    public function notes(): BelongsToMany
    {
        return $this->belongsToMany(Note::class, 'dog_dictionary_note_map', 'dog_dictionary_idx', 'note_idx', 'idx', 'idx');
    }

    public function createUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'create_user_idx', 'idx');
    }

    public function updateUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'update_user_idx', 'idx');
    }

    public function deleteUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'delete_user_idx', 'idx');
    }
}
