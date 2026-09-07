<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;
    protected $fillable = [

'supplier_id',
'user_id',
'invoice_number',
'title',
'cus_name',
'phone',
'email',
'post_code',
'baggage',
'booking_conf_num',
'dept_loc',
'dest_loc',
'dept_date',
'return_date',
'flight_type',
'flight_class',
'airline_id',
'flight_details',
'airline_segments',
'sale_price',
'supplier_cost',
'profit',
'payment_type',
'booking_stage',
'recived_amount',
'remaining_amount',
'due_date',
'no_passengers',
'created_at',
'updated_at',
'stop_over',

    ];
    public function user(){
    return $this->belongsTo(User::class);
}
public function airline(){
    return $this->belongsTo(Airline::class,);
}
public function passengers() {
    return $this->hasMany(Passenger::class);
}
public function comments()
{
    return $this->hasMany(Comment::class, 'booking_id');
}
}


