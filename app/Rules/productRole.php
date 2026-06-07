<?php

namespace App\Rules;

use App\Models\products;
use Illuminate\Contracts\Validation\Rule;

class productRole implements Rule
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
         return products::where('name',$value)->exists();
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return'This section product name does not exist.';
    }
}
