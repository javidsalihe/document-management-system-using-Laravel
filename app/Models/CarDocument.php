<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CarDocument extends Model
{
    protected $fillable = ['car_id', 'file_path', 'type', 'user_id'];

    public function car()
    {
        return $this->belongsTo(Car::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
