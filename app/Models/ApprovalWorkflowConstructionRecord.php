<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApprovalWorkflowConstructionRecord extends Model
{
    protected $table = 'b0257_record';

    protected $fillable = ['job_code', 'site_name', 'cost_to_date', 'report_on', 'site_note', 'quantity_count'];

    protected $casts = ['cost_to_date' => 'decimal:2', 'report_on' => 'date'];
}
