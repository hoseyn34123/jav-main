<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class ColorRequest extends FormRequest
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
        return [
            'title'=> 'required|max:255',
            'hex_code' => 'required|max:255',
        ];
    }

    public function messages()
    {
        return [
            'title.max' => 'تعداد کاراکتر های عنوان نباید بیش از 255 عدد باشد',
            'title.required' => 'لطفا عنوان را وارد کنید',
            'hex_code.max' => 'تعداد کاراکتر های کد رنگ نباید بیش از 255 عدد باشد',
            'hex_code.required' => 'لطفا کد رنگ را وارد کنید',
        ];
    }
}
