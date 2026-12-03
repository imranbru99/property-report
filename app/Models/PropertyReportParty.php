<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertyReportParty extends Model
{
    protected $table = 'b0419_party';

    protected $fillable = ['account_name', 'contact_name', 'since_on', 'channel_name', 'window_end', 'approved_flag'];

    protected $casts = ['since_on' => 'date', 'window_end' => 'datetime', 'approved_flag' => 'boolean'];
}
