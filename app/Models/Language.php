<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Language extends Model
{
    protected $fillable = [
        'name',
        'native_name',
        'en_name',
        'dir',
        'default',
    ];

    public function scopeGetDefault($query)
    {
        return $query->where('default', true);
    }

}
