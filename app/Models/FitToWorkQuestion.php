<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FitToWorkQuestion extends Model
{
    use HasFactory;

    protected $table = 'fit_to_work_questions';

    protected $fillable = [
        'question_code',
        'question_indonesian',
        'question_english',
        'question_type',
        'options',
        'placeholder',
        'category',
        'is_mandatory_when_yes',
        'risk_level',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'options' => 'array',
        'is_mandatory_when_yes' => 'boolean',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];
}
