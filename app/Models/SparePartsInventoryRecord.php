<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SparePartsInventoryRecord extends Model
{
    protected $table = 'b0204_record';

    protected $fillable = ['sku_code', 'bin_code', 'on_hand', 'released', 'reference_code', 'tax_amount'];

    protected $casts = ['released' => 'boolean', 'tax_amount' => 'decimal:2'];
}
