<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertyReportRecord extends Model
{
    protected $table = 'b0419_record';

    protected $fillable = ['property_code', 'address_line', 'available_on', 'property_state', 'opened_on', 'quantity_count'];

    protected $casts = ['available_on' => 'date', 'opened_on' => 'date'];
}
