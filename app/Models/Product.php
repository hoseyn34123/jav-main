<?php

namespace App\Models;

use App\Traits\TextContentTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory, SoftDeletes, TextContentTrait;

    protected $fillable = [
        'url',
        'category_id',
        'status',
        'primary_image_id',
    ];

    protected $appends = ['default_title'];

    public function category()
    {
        return $this->belongsTo(ProductCategory::class, 'category_id');
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }

    public function primaryImage()
    {
        return $this->belongsTo(ProductImage::class, 'primary_image_id');
    }

    public function variants()
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function specGroups()
    {
        return $this->belongsToMany(Specification::class, 'product_specs');
    }

    public function specOptions()
    {
        return $this->belongsToMany(Specification::class, 'product_spec_options', 'product_id', 'option_specification_id');
    }
}
