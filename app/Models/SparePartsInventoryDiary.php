<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SparePartsInventoryDiary extends Model
{
    protected $table = 'b0204_diary';

    protected $fillable = ['owner_name', 'entry_body', 'severity', 'public_flag', 'diary_note', 'happened_on'];

    protected $casts = ['public_flag' => 'boolean', 'happened_on' => 'date'];
}
