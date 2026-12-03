<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SparePartsInventorySupply extends Model
{
    protected $table = 'b0204_supply';

    protected $fillable = ['item_name', 'pack_qty', 'lead_days', 'min_order', 'quality_ok', 'tax_number'];

    protected $casts = ['quality_ok' => 'boolean'];
}
