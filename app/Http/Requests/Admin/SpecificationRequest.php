<?php

namespace App\Http\Requests\Admin;

use App\Models\Language;
use Illuminate\Foundation\Http\FormRequest;

class SpecificationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules()
    {
        $rules = [
            'title' => 'required|array',
        ];

        foreach (Language::all() as $lang) {
            $rules["title.{$lang->en_name}"] = 'required|max:255';
        }

        return $rules;
    }

    public function messages()
    {
        return [
            'title.required' => 'لطفا عنوان را وارد کنید',
            'title.array' => 'فرمت عنوان اشتباه است',
            'title.*.required' => 'لطفا عنوان را برای همه زبان‌ها وارد کنید',
            'title.*.max' => 'تعداد کاراکتر های عنوان نباید بیش از 255 عدد باشد',
        ];
    }
}
