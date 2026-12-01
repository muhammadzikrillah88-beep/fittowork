<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FitToWorkSupervisor extends Model
{
    use HasFactory;

    protected $table = 'fit_to_work_supervisors';

    protected $fillable = [
        'nik',
        'name',
        'position',
        'department',
        'phone',
        'email',
        'site_code',
        'company_code',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function getFormattedNameAttribute(): string
    {
        return "{$this->name} - {$this->position}";
    }
}
