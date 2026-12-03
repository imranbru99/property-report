<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertyReportDiary extends Model
{
    protected $table = 'b0419_diary';

    protected $fillable = ['witness_name', 'public_flag', 'next_step', 'diary_note', 'follow_up_on', 'severity'];

    protected $casts = ['public_flag' => 'boolean', 'follow_up_on' => 'date'];
}
