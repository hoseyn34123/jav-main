<?php

namespace App\Models;

use App\Library\UploaderImage;
use App\Traits\TextContentTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class StaticPage extends Model
{
    use HasFactory,SoftDeletes,TextContentTrait;
    protected $fillable = [
        'url',
    ];

}
