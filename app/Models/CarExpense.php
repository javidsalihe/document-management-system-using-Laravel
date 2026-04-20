<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CarExpense extends Model
{
    protected $fillable = ['car_id', 'user_id', 'expense_type', 'amount', 'date', 'description'];

    public function car()
    {
        return $this->belongsTo(Car::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
