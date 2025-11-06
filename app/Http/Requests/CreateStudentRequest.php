<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateStudentRequest extends FormRequest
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
    public function rules(): array{
         return [
            //
            'name'=>    'required',
            'phones'=>    'required',
            'country_id'=>    'required',
            'nationalID'=>    'required',
            'active'=>    'required',
             'photo' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp',



        ];
    }

    public function messages(): array
    {
        return [
            //
            'name.required'=>   '  حقل الاسم مطلوب يا معلم  ',
            'phones.required'=>   '  حقل الهاتف مطلوب يا معلم  ',
            'country_id.required'=>   '  حقل الدولة  مطلوب يا معلم  ',
            'nationalID.required'=>   '  حقل الهوية   مطلوب يا معلم  ',
            'active.required'=>   '  حقل التفعيل مطلوب يا معلم  ',
            'photo.image' => 'يجب أن يكون الملف صورة.',
            'photo.mimes' => 'امتداد الصورة غير مدعوم. الرجاء استخدام jpg, jpeg, png, gif, أو webp.',



        ];
    }

}
