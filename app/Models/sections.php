<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class sections extends Model
{
    use HasFactory;
    protected $table = "sections";
    protected $fillable = [
        'name',
        'note',
        
    ];

    protected $hidden = [
    'created_at',
    'updated_at'
];

}
