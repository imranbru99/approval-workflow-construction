<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApprovalWorkflowConstructionSupply extends Model
{
    protected $table = 'b0257_supply';

    protected $fillable = ['item_name', 'next_delivery', 'quality_ok', 'warehouse_name', 'tax_number', 'currency_code'];

    protected $casts = ['next_delivery' => 'date', 'quality_ok' => 'boolean'];
}
