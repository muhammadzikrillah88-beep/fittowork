<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FitToWorkCriteria extends Model
{
    use HasFactory;

    protected $table = 'fit_to_work_criteria';

    protected $fillable = [
        'criteria_code',
        'name',
        'category',
        'normal_min',
        'normal_max',
        'warning_min',
        'warning_max',
        'unfit_threshold',
        'unit',
        'action_guideline',
        'is_active',
    ];

    protected $casts = [
        'normal_min' => 'float',
        'normal_max' => 'float',
        'warning_min' => 'float',
        'warning_max' => 'float',
        'is_active' => 'boolean',
    ];
}
