<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmComplianceParty extends Model
{
    protected $table = 'b0515_party';

    protected $fillable = ['account_name', 'contact_name', 'credit_ok', 'window_start', 'approved_flag', 'source_name'];

    protected $casts = ['credit_ok' => 'boolean', 'window_start' => 'datetime', 'approved_flag' => 'boolean'];
}
