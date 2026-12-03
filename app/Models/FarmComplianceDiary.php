<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmComplianceDiary extends Model
{
    protected $table = 'b0515_diary';

    protected $fillable = ['entry_title', 'happened_at', 'location_name', 'public_flag', 'next_step', 'diary_note'];

    protected $casts = ['happened_at' => 'datetime', 'public_flag' => 'boolean'];
}
