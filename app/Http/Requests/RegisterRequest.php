<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Override;

class RegisterRequest extends FormRequest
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

    
    public function rules()
    {
        
            return [
            'name'     => 'required|string|min:3|max:50',
            'email'    => 'required|string|email|max:191|unique:users,email',
            'password' => 'required|string|min:6',
        ];


    }

    #[Override]
    public function messages()
    {
        return [
            'name.required'     => 'الاسم مطلوب ولا يمكن تركه فارغاً.',
            'name.min'          => 'يجب ألا يقل الاسم عن 3 أحرف.',
            'email.required'    => 'البريد الإلكتروني حقل إجباري.',
            'email.email'       => 'يرجى إدخال بريد إلكتروني بشكل صحيح.',
            'email.unique'      => 'هذا البريد الإلكتروني مسجل لدينا بالفعل.',
            'password.required' => 'كلمة المرور مطلوبة.',
            'password.min'      => 'يجب ألا تقل كلمة المرور عن 6 أحرف.',
           
        ];
    }
}
