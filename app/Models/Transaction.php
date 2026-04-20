<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'from_user_id', 'to_user_id', 'from_country_id', 'from_city_id', 'to_country_id', 'to_city_id',
        'sent_currency_id', 'sent_amount', 'received_currency_id', 'received_amount', 'exchange_rate',
        'exchange_rate_id', 'converted_amount', 'remaining_amount', 'transaction_type_id',
        'money_status_id', 'payment_category_id', 'branch_id'
    ];

    public function fromUser() {
        return $this->belongsTo(User::class, 'from_user_id');
    }

    public function toUser() {
        return $this->belongsTo(User::class, 'to_user_id');
    }

    public function fromCountry() {
        return $this->belongsTo(Country::class, 'from_country_id');
    }

    public function toCountry() {
        return $this->belongsTo(Country::class, 'to_country_id');
    }

    public function sentCurrency() {
        return $this->belongsTo(Currency::class, 'sent_currency_id');
    }

    public function receivedCurrency() {
        return $this->belongsTo(Currency::class, 'received_currency_id');
    }

    public function exchangeRate() {
        return $this->belongsTo(ExchangeRate::class);
    }

    public function transactionType() {
        return $this->belongsTo(TransactionType::class);
    }

    public function moneyStatus() {
        return $this->belongsTo(MoneyStatus::class);
    }

    public function paymentCategory() {
        return $this->belongsTo(PaymentCategory::class);
    }

    public function branch() {
        return $this->belongsTo(Branch::class);
    }

    public function tags() {
        return $this->belongsToMany(Tag::class, 'tag_transactions');
    }
}
