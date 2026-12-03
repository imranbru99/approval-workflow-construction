<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApprovalWorkflowConstructionCrew extends Model
{
    protected $table = 'b0257_crew';

    protected $fillable = ['role_title', 'hired_on', 'review_on', 'badge_code', 'crew_note', 'language_name'];

    protected $casts = ['hired_on' => 'date', 'review_on' => 'date'];
}
