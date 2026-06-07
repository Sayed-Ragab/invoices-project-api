<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;
use App\Models\sections;
class sectionRole implements Rule
{
    
    public function __construct()
    {
        //
    }

   
    public function passes($attribute, $value)
    {
         return sections::where('name', $value)->exists();
    }

    
    public function message()
    {
        return 'This section name does not exist.';
    }
}
