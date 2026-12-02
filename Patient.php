<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; 
use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    use HasFactory; 

    protected $fillable = [
        'nik',
        'name',
        'address',
        'date_of_birth',
        'gender',
        'phone_number',
    ];
}
