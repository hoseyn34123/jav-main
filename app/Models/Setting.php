<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = ['value','title','key'];
    public static function getTitle($key){
        return Setting::where('key',$key)->first()->title;
    }
    public static function getValue($key){
        return Setting::where('key',$key)->first()->value;
    }
    public static function setValue($key,$value){
        return Setting::where('key',$key)->update([
            'value' => $value
        ]);
    }
}
