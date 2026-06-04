<?php

namespace App\Models;

use App\Traits\ImageTrait;
use App\Traits\TextContentTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Article extends Model
{
    use HasFactory,SoftDeletes,TextContentTrait;
    protected $fillable = [
        'url',
        'image',
        'category_id'
    ];

    public static $image_path = "article";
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
    public function category()
    {
        return $this->belongsTo(ArticleCategory::class, 'category_id');
    }

    public function related_articles()
    {
        return $this->belongsToMany(
            Article::class,
            'related_articles',
            'article_id',
            'related_article_id'
        );
    }
}
