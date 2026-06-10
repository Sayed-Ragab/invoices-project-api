<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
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
     * @return array<string, mixed>
     */
    public function rules()
    {
        
        return [
           'email' => 'required|string|email',
        'password' => 'required|string|min:6',
        ];
        
    }

    public function massages()
    {
        return [
            'email.required'    => 'البريد الإلكتروني مطلوب للدخول.',
            'email.email'       => 'يرجى إدخال بريد إلكتروني صحيح.',
            'password.required' => 'كلمة المرور مطلوبة.',
            'password.min'      => 'كلمة المرور يجب ألا تقل عن 9 أحرف.',
        ];
    }
}
