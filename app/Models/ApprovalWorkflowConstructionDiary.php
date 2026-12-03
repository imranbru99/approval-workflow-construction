<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApprovalWorkflowConstructionDiary extends Model
{
    protected $table = 'b0257_diary';

    protected $fillable = ['owner_name', 'location_name', 'follow_up_on', 'closed_flag', 'witness_name', 'happened_at'];

    protected $casts = ['follow_up_on' => 'date', 'closed_flag' => 'boolean', 'happened_at' => 'datetime'];
}
