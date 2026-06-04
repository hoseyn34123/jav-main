<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class AdminUserRequest extends FormRequest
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
            'name' => 'required|max:255',
            'role_id' => 'required',
            'email' => 'required|email|max:255|unique:users,email,'.$id.',id,deleted_at,NULL',
            'password' =>  ( $id != null ? "nullable" : "required" ) .'|string|min:6|max:255',
            'repeat_password' =>  ( $id != null ? "nullable" : "required" ) .'|same:password',
        ];
    }

    public function messages()
    {
        return [
            'role_id.required' => 'لطفا یک نقش برای مدیر انتخاب کنید',
            'name.required' => 'نام مدیر اجباری است',
            'name.max' => 'نام مدیر باید کمتر از 255 کاراکتر باشد',
            'email.required' => 'ایمیل الزامی است.',
            'email.email' => 'فرمت ایمیل معتبر نیست.',
            'email.max' => 'ایمیل باید حداکثر 255 کاراکتر باشد.',
            'email.unique' => 'ایمیل برای کاربری دیگر است.',
            'password.required' => 'رمز عبور الزامی است.',
            'password.min' => 'رمز عبور باید حداقل 6 کاراکتر باشد.',
            'password.max' => 'رمز عبور باید حداکثر 255 کاراکتر باشد.',
            'repeat_password.required' => 'تکرار رمز عبور الزامی است.',
            'repeat_password.same' => 'تکرار رمز عبور با رمز عبور اصلی مطابقت ندارد.',
        ];
    }
}
