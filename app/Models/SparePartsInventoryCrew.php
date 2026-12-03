<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SparePartsInventoryCrew extends Model
{
    protected $table = 'b0204_crew';

    protected $fillable = ['role_title', 'hourly_rate', 'phone_no', 'station_name', 'badge_code', 'language_name'];

    protected $casts = ['hourly_rate' => 'decimal:2'];
}
