<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules()
    {
        $id = request()->segment(5);
        return [
            'title'            => 'required|max:255',
            'url'              => 'required|unique:products,url,' . $id . ',id,deleted_at,NULL',
            'category_id'      => 'required|integer|exists:product_categories,id',
            'status'           => 'nullable',
            'title_seo'        => 'max:255',
            'description_seo'  => 'max:255',
        ];
    }

    public function messages()
    {
        return [
            'title.required'       => 'عنوان محصول را وارد کنید',
            'title.max'            => 'عنوان محصول حداکثر ۲۵۵ کاراکتر است',
            'url.required'         => 'لینک محصول را وارد کنید',
            'url.unique'           => 'این لینک قبلا استفاده شده است',
            'category_id.required' => 'دسته بندی محصول را انتخاب کنید',
            'category_id.exists'   => 'دسته بندی نامعتبر است',
            'title_seo.max'        => 'عنوان سئو حداکثر ۲۵۵ کاراکتر است',
            'description_seo.max'  => 'توضیحات سئو حداکثر ۲۵۵ کاراکتر است',
        ];
    }
}
