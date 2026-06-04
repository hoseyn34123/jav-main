<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class ArticleCategoryRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules()
    {
        $id = request()->segment(5);
        return [
            'title'=> 'required|max:255',
            'url' => 'required|unique:article_categories,url,'.$id.',id,deleted_at,NULL',
            'title_seo' => 'max:255',
            'description_seo' => 'max:255',
            'image'=> 'image',
            "parent_id" => "integer|nullable",
        ];
    }

    public function messages()
    {
        return [
            'title.max' => 'تعداد کاراکتر های عنوان نباید بیش از 255 عدد باشد',
            'title.required' => 'لطفا عنوان را وارد کنید',
            'parent_id.integer' => 'لطفا دسته مادر را درست وارد کنید',
            'url.required' => 'لطفا لینک را وارد کنید',
            'url.unique' => 'از این لینک قبلا استفاده کرده اید',
            'description.required' => 'لطفا توضیحات را وارد کنید',
            'title_seo.max' => 'تعداد کاراکتر های عنوان سئو نباید بیش از 255 عدد باشد',
            'description_seo.max' => 'تعداد کاراکتر های توضیحات سئو نباید بیش از 255 عدد باشد',
            'image.image' => 'فرمت عکس مشکل دارد',
        ];
    }
}
