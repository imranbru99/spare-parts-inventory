<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SparePartsInventoryParty extends Model
{
    protected $table = 'b0204_party';

    protected $fillable = ['account_name', 'contact_name', 'city_name', 'opened_on', 'money_amount', 'balance_due'];

    protected $casts = ['opened_on' => 'date', 'money_amount' => 'decimal:2', 'balance_due' => 'decimal:2'];
}
