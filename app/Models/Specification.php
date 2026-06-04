<?php

namespace App\Models;

use App\Traits\TextContentTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Specification extends Model
{
    use HasFactory, SoftDeletes, TextContentTrait;

    protected $fillable = [
        'parent_id',
        'type',
        'sort',
    ];

    public function parent()
    {
        return $this->belongsTo(Specification::class, 'parent_id');
    }

    public function children()
    {
        $list = [$this->id];
        foreach (Specification::where("parent_id", $this->id)->get() ?? [] as $item) {
            $list = array_merge($list, $item->children());
        }
        return $list;
    }
}
