<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class SliderRequest extends FormRequest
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
        $id = request()->segment(4);
        return [
            'title' => ['required', 'array'],
            'title.*' => ['nullable', 'string', 'max:255'],
            'image' => (!$id ? "required" : 'nullable') . '|image',
            'mobile_image' => 'nullable|image',
        ];
    }

    public function messages()
    {
        return [
            'title.required' => 'فیلد عنوان‌ها الزامی است.',
            'title.array'    => 'ساختار عنوان‌ها باید به صورت آرایه باشد.',

            'title.*.string' => 'هر مقدار عنوان باید یک رشته معتبر باشد.',
            'title.*.max'    => 'عنوان هر زبان نباید بیش از ۲۵۵ کاراکتر باشد.',

            'image.required' => 'لطفا تصویر دسکتاپ را انتخاب کنید.',
            'image.image' => 'فرمت تصویر دسکتاپ معتبر نیست. لطفاً یک فایل تصویری انتخاب کنید.',

            'mobile_image.image' => 'فرمت تصویر موبایل معتبر نیست. لطفاً یک فایل تصویری انتخاب کنید.',
        ];
    }
}
