<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderDetail extends Model
{
    use HasFactory;
    protected $fillable = ['first_name', 'last_name', 'address1', 'city', 'state', 'zipcode'];
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function customeraddress()
    {
        return $this->belongsTo(CustomerAddress::class, 'customer_id');
    }
    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }
}
