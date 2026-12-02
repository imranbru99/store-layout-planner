<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StoreLayoutPlannerDiary extends Model
{
    protected $table = 'b0045_diary';

    protected $fillable = ['entry_title', 'happened_at', 'follow_up_on', 'closed_flag', 'witness_name', 'cost_impact'];

    protected $casts = ['happened_at' => 'datetime', 'follow_up_on' => 'date', 'closed_flag' => 'boolean', 'cost_impact' => 'decimal:2'];
}
