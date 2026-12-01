<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = [
        'nik',
        'name',
        'gender',
        'age',
        'department',
        'position',
        'site',
        'phone',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'age' => 'integer',
    ];

    public function fitToWorkChecks(): HasMany
    {
        return $this->hasMany(FitToWorkCheck::class);
    }
}
