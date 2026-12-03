<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApprovalWorkflowConstructionParty extends Model
{
    protected $table = 'b0257_party';

    protected $fillable = ['account_name', 'contact_name', 'open_balance', 'since_on', 'quantity_count', 'approved_flag'];

    protected $casts = ['open_balance' => 'decimal:2', 'since_on' => 'date', 'approved_flag' => 'boolean'];
}
