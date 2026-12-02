<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StoreLayoutPlannerParty extends Model
{
    protected $table = 'b0045_party';

    protected $fillable = ['shopper_name', 'loyalty_code', 'visit_count', 'preferred_aisle', 'location_name', 'condition_note'];

    protected $casts = [];
}
