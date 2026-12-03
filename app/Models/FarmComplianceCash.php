<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmComplianceCash extends Model
{
    protected $table = 'b0515_cash';

    protected $fillable = ['money_title', 'payer_name', 'chase_on', 'currency_code', 'late_fee', 'approved_flag'];

    protected $casts = ['chase_on' => 'date', 'late_fee' => 'decimal:2', 'approved_flag' => 'boolean'];
}
