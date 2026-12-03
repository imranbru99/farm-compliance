<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmComplianceRecord extends Model
{
    protected $table = 'b0515_record';

    protected $fillable = ['control_name', 'rule_ref', 'next_due', 'opened_on', 'window_start', 'sequence_no'];

    protected $casts = ['next_due' => 'date', 'opened_on' => 'date', 'window_start' => 'datetime'];
}
