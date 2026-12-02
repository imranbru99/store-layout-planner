<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StoreLayoutPlannerCrew extends Model
{
    protected $table = 'b0045_crew';

    protected $fillable = ['crew_name', 'shift_name', 'hourly_rate', 'active_crew', 'station_name', 'crew_note'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'active_crew' => 'boolean'];
}
