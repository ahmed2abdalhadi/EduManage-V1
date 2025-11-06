<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class Createtraingcourse extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }


     public function rules(): array
    {
        return [
            'courseID'=>    'required',
            'start_date'=>    'required',
            'end_date'=>    'required',
            'price'=>    'required',

        ];
    }

    public function messages(): array
    {
        return [
            //

            'courseID.required'=>   '  حقل الكورس مطلوب يا معلم  ',
            'start_date.required'=>   '  حقل تاريخ البداية  مطلوب يا معلم  ',
            'end_date.required'=>   '  حقل تاريخ النهاية  مطلوب يا معلم  ',
            'price.required'=>   '  حقل السعر مطلوب يا معلم  ',



        ];
    }

}
