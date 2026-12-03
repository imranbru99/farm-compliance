<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmComplianceCrew extends Model
{
    protected $table = 'b0515_crew';

    protected $fillable = ['crew_name', 'shift_name', 'hourly_rate', 'hours_week', 'review_on', 'badge_code'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'review_on' => 'date'];
}
