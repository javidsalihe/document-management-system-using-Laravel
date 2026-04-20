<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Car extends Model
{
    protected $fillable = ['car_type_id', 'seller_id', 'buyer_id', 'status_id', 'notes'];

    public function type()
    {
        return $this->belongsTo(Car_type::class, 'car_type_id');
    }

    public function seller()
    {
        return $this->belongsTo(Seller::class);
    }

    public function buyer()
    {
        return $this->belongsTo(Buyer::class);
    }

    public function status()
    {
        return $this->belongsTo(Car_status::class);
    }

    public function financial()
    {
        return $this->hasOne(CarFinancial::class);
    }

    public function expenses()
    {
        return $this->hasMany(CarExpense::class);
    }

    public function trackingLogs()
    {
        return $this->hasMany(CarTrackingLog::class);
    }

    public function documents()
    {
        return $this->hasMany(CarDocument::class);
    }
}
