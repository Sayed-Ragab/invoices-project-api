<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ReportController extends FormRequest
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
        'status' => 'required|in:paid,unpaid',
        'start_at' => 'nullable|date',
        'end_at' => 'nullable|date|after_or_equal:start_at',
    ];
        
    }
}
