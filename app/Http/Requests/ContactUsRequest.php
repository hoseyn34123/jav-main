<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContactUsRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name'=> 'required|min:3|max:75',
            'mobile' => 'required',
            'message' => 'required',
        ];
    }

    public function messages()
    {
        return [

            'mobile.required' => '  لطفا شماره همراه راوارد نمایید',
            'message.required' => '  لطفا پیام خود راوارد نمایید',
            'name.required' => 'لطفا نام و نام خانوادگی را وارد نمایید',
            'name.min' => ' حداقل نام و نام خانوادگی باید 3 کارگتر باشد.',
            'name.max' => ' حداکثر نام و نام خانوادگی باید 75 کارکتر باشد',
        ];
    }
}
