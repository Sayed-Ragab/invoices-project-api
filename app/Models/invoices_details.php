<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class invoices_details extends Model
{
    use HasFactory;
     protected $fillable = [
        'invoices_id',
        'invoice_number',
        'product',
        'section',
        'status',
        'value_status',
        'note',
        'payment_date',
    ];
}
