<?php

namespace App\Http\Requests;

use App\Rules\invoicesRole;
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
            
        'invoice_number' => ['required|unique:invoices,invoice_number', new invoicesRole],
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

    public function messages(){
        return [
            'invoice_number.required'    => 'حقل رقم الفاتورة مطلوب.',
            'invoice_number.unique'      => 'رقم الفاتورة هذا مسجل مسبقاً بالنظام.',
            'invoice_Date.required'      => 'تاريخ الفاتورة مطلوب.',
            'invoice_Date.date'          => 'صيغة تاريخ الفاتورة غير صحيحة.',
            'Due_date.required'          => 'تاريخ الاستحقاق مطلوب.',
            'Due_date.date'              => 'صيغة تاريخ الاستحقاق غير صحيحة.',
            'Due_date.after_or_equal'    => 'يجب أن يكون تاريخ الاستحقاق مساوياً أو بعد تاريخ الفاتورة.',
            'product.required'           => 'حقل المنتج مطلوب.',
            'section_id.required'        => 'يجب اختيار القسم التابع له الفاتورة.',
            'section_id.exists'          => 'القسم الذي تم اختياره غير موجود بالنظام.',
            'Amount_collection.required' => 'حقل مبلغ التحصيل مطلوب.',
            'Amount_collection.numeric'  => 'يجب أن يكون مبلغ التحصيل عبارة عن رقم.',
            'Amount_Commission.required' => 'حقل مبلغ العموله مطلوب.',
            'Amount_Commission.numeric'  => 'يجب أن يكون مبلغ العموله عبارة عن رقم.',
            'Rate_VAT.required'          => 'نسبة ضريبة القيمة المضافة مطلوبة.',
            'Rate_VAT.max'               => 'نسبة الضريبة لا يمكن أن تتجاوز 100%.',
            'pic.required'               => 'يجب إرفاق ملف أو صورة مع الفاتورة.',
            'pic.mimes'                  => 'المرفقات المسموح بها فقط هي: jpg, jpeg, png, pdf.',
            'pic.max'                    => 'حجم الملف المرفق لا يجب أن يتعدى 2 ميجابايت.',
        ];
    }
}
