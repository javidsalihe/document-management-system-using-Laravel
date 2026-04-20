<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CarTrackingLog extends Model
{
    protected $fillable = ['car_id', 'status_id', 'city_id', 'user_id', 'date', 'description'];

    public function car()
    {
        return $this->belongsTo(Car::class);
    }

    public function status()
    {
        return $this->belongsTo(Car_status::class);
    }

    public function city()
    {
        return $this->belongsTo(City::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
