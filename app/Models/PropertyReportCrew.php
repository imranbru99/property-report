<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertyReportCrew extends Model
{
    protected $table = 'b0419_crew';

    protected $fillable = ['phone_no', 'station_name', 'skill_name', 'review_on', 'emergency_name', 'language_name'];

    protected $casts = ['review_on' => 'date'];
}
