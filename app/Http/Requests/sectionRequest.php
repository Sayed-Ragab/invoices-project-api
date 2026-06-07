<?php

namespace App\Http\Requests;

use App\Rules\sectionRole;
use Illuminate\Foundation\Http\FormRequest;
use Override;

class sectionRequest extends FormRequest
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
        'name' => ['required|string|max:255',new sectionRole],
         'note' => 'nullable|string',

        ];
    }

     
        public function messages()
        {
            return  [
            
            'name.required'=>'please Enter your name',
            'name.max'=>'Name must not exceed 255 characters',

            ];
        
        }
    }

