<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StoreLayoutPlannerSupply extends Model
{
    protected $table = 'b0045_supply';

    protected $fillable = ['supplier_name', 'sku_code', 'last_cost', 'next_delivery', 'preferred', 'tax_number'];

    protected $casts = ['last_cost' => 'decimal:2', 'next_delivery' => 'date', 'preferred' => 'boolean'];
}
