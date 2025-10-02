<?php

namespace App\Http\Controllers;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Controller extends Model
{
    use HasFactory;

    protected $table = [
        'students',
        'products',
        'brands'
    ];

    protected $fillable = [
        'name',
        'age',
        'state_of_origin',
        'class',
    ];

    

    

    
}
