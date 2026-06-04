<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class ProductImageRequest extends FormRequest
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
            'image'=> 'image|required',
            'product_id'=> 'required|integer',
        ];
    }

    public function messages()
    {
        return [
            'image.required' => 'لطفا عکس را وارد کنید',
            'image.image' => 'فرمت عکس مشکل دارد',
        ];
    }
}
