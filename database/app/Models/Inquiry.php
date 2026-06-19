<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inquiry extends Model
{
    use HasFactory;
        protected $fillable = [
        'name',
    'email',
    'phone',
    'destination',
    'departure',
    'checkindate',
    'checkoutdate',
    'adult',
    'children',
    'infant',
    'type',
    'airline',
    'flightType',
    ];
}



