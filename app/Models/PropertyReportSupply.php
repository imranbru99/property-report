<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertyReportSupply extends Model
{
    protected $table = 'b0419_supply';

    protected $fillable = ['contact_name', 'quality_ok', 'supply_note', 'tax_number', 'lead_days', 'next_delivery'];

    protected $casts = ['quality_ok' => 'boolean', 'next_delivery' => 'date'];
}
