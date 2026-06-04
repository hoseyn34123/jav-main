<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class LanguageRequest extends FormRequest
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
            'name'=> 'required|max:60',
            'en_name'=> 'required|max:60',
            'native_name'=> 'required|max:60',
        ];
    }

    public function messages()
    {
        return [

            'name.required' => 'نام زبان اجباری است.',
            'name.max' => 'تعداد کاراکترهای نام زبان نباید بیش از 60 کاراکتر باشد.',

            'en_name.required' => 'نام زبان به انگلیسی اجباری است.',
            'en_name.max' => 'تعداد کاراکترهای نام زبان به انگلیسی نباید بیش از 60 کاراکتر باشد.',

            'native_name.required' => 'نام زبان به همان زبان اجباری است.',
            'native_name.max' => 'تعداد کاراکترهای "نام زبان به همان زبان" نباید بیش از 60 کاراکتر باشد.',

        ];
    }
}
