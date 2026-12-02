<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StoreLayoutPlannerCash extends Model
{
    protected $table = 'b0045_cash';

    protected $fillable = ['money_title', 'issued_on', 'due_on', 'net_amount', 'tax_amount', 'money_note'];

    protected $casts = ['issued_on' => 'date', 'due_on' => 'date', 'net_amount' => 'decimal:2', 'tax_amount' => 'decimal:2'];
}
