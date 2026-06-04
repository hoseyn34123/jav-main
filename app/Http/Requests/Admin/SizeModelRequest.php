<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class SizeModelRequest extends FormRequest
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
            'title' => 'required|max:255',
        ];
    }

    public function messages()
    {
        return [
            'title.required' => 'عنوان اجباری است',
            'title.max' => 'عنوان باید کمتر از 255 کاراکتر باشد',
        ];
    }
}
