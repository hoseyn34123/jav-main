<?php

namespace App\Models;

use App\Traits\TextContentTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductCategory extends Model
{
    use HasFactory,SoftDeletes,TextContentTrait;
    protected $fillable = [
        'url',
        'image',
        'parent_id'
    ];
    protected $appends = ['default_title'];

    public static $image_path = "product-category";
    public static $image_size = [
        'image' => [
            'small' => '400',
            'main' => '700',
            'large' => '1080',
        ]
    ];
    public function get_image($size = 'main'){
        $src = 'uploads/'.self::$image_path.'/'.$size.'/'.@$this->image;
        if (file_exists($src) && strlen(@$this->image) ) {
            return asset($src);
        }else{
            return asset('admin/img/not-found.jpg');
        }
    }
    public function children(){
        $list = [$this->id];
            foreach (ProductCategory::where("parent_id",$this->id)->get() ?? [] as $item) {
                $list = array_merge($list,$item->children());
            }
        return $list;
    }

    public function parent(){
        return $this->belongsTo(ProductCategory::class, 'parent_id');
    }

}
