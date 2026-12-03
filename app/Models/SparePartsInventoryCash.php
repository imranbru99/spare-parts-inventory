<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SparePartsInventoryCash extends Model
{
    protected $table = 'b0204_cash';

    protected $fillable = ['payer_name', 'issued_on', 'receipt_sent', 'currency_code', 'late_fee', 'approved_flag'];

    protected $casts = ['issued_on' => 'date', 'receipt_sent' => 'boolean', 'late_fee' => 'decimal:2', 'approved_flag' => 'boolean'];
}
