<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApprovalWorkflowConstructionCash extends Model
{
    protected $table = 'b0257_cash';

    protected $fillable = ['payer_name', 'tax_amount', 'paid_amount', 'chase_on', 'late_fee', 'approved_flag'];

    protected $casts = ['tax_amount' => 'decimal:2', 'paid_amount' => 'decimal:2', 'chase_on' => 'date', 'late_fee' => 'decimal:2', 'approved_flag' => 'boolean'];
}
