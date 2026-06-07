<?php

namespace App\Rules;

use App\Models\invoices;
use App\Models\products;
use Illuminate\Contracts\Validation\Rule;

class invoicesRole implements Rule
{
    /**
     * Create a new rule instance.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

   
    public function passes($attribute, $value)
    {
        return invoices::where('invoices_number',$value)->exists();
    }

    public function message()
    {
        return 'This section invoices number does not exist.';
    }
}
