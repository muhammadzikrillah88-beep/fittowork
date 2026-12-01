<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FitToWorkNextAction extends Model
{
    use HasFactory;

    protected $table = 'fit_to_work_next_actions';

    protected $fillable = [
        'action_code',
        'action_name',
        'action_type',
        'severity_trigger',
        'target_role',
        'description',
        'duration_minutes',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'duration_minutes' => 'integer',
        'sort_order' => 'integer',
        'is_active' => 'boolean',
    ];
}
