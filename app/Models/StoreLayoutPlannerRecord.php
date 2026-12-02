<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StoreLayoutPlannerRecord extends Model
{
    protected $table = 'b0045_record';

    protected $fillable = ['counter_name', 'sku_code', 'aisle_code', 'sold_on', 'approved_flag', 'source_name'];

    protected $casts = ['sold_on' => 'date', 'approved_flag' => 'boolean'];
}
