<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Car_status extends Model
{
    protected $fillable = ['name', 'brand', 'model', 'year'];

    public function cars()
    {
        return $this->hasMany(Car::class);
    }
}
