<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Text extends Model
{

    protected $fillable = [
        'morphable_id',
        'morphable_type',
        'language_id',
        'field_name',
        'content',
    ];

    public $timestamps = false;
    public function morphable(): MorphTo
    {
        return $this->morphTo();
    }
    public function scopeLanguage($query,$id)
    {
        return $query->where('language_id', $id);
    }

}
