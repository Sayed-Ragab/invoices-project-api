<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class invoicesRequest extends FormRequest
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
            
        'invoice_number' => 'required|unique:invoices,invoice_number',
        'invoice_Date' => 'required|date',
        'Due_date' => 'required|date|after_or_equal:invoice_Date',

        'product' => 'required|string',
        'section_id' => 'required|exists:sections,id',

        'Amount_collection' => 'required|numeric|min:0',
        'Amount_Commission' => 'required|numeric|min:0',
        'Rate_VAT' => 'required|numeric|min:0|max:100',
        'Discount' => 'nullable|numeric|min:0',

        'note' => 'nullable|string',

        'pic' => 'required|image|mimes:jpg,jpeg,png,pdf|max:2048',
    ];
    
    }
}
