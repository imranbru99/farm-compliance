<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmComplianceSupply extends Model
{
    protected $table = 'b0515_supply';

    protected $fillable = ['supplier_name', 'sku_code', 'last_cost', 'lead_days', 'contract_until', 'tax_number'];

    protected $casts = ['last_cost' => 'decimal:2', 'contract_until' => 'date'];
}
