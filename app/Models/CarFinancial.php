<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CarFinancial extends Model
{
    protected $fillable = [
        'car_id', 'purchase_price', 'purchase_date', 'sale_price',
        'sale_date', 'payment_to_seller_date', 'payment_from_buyer_date',
        'total_cost', 'profit'
    ];

    public function car()
    {
        return $this->belongsTo(Car::class);
    }
}
