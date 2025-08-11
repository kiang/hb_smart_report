<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ReportType extends Model
{
    protected $fillable = [
        'name',
        'description',
        'frequency',
        'target_departments',
        'start_date',
        'end_date',
        'is_active',
        'instructions',
    ];

    protected $casts = [
        'target_departments' => 'array',
        'start_date' => 'date',
        'end_date' => 'date',
        'is_active' => 'boolean',
    ];

    public function reports(): HasMany
    {
        return $this->hasMany(Report::class);
    }

    public function getFrequencyTextAttribute(): string
    {
        return match ($this->frequency) {
            'yearly' => '年報',
            'half_yearly' => '半年報',
            'seasonal' => '季報',
            'bi_monthly' => '雙月報',
            'monthly' => '月報',
            'weekly' => '週報',
            'irregular' => '不定期',
            default => $this->frequency,
        };
    }

    public function getTargetDepartmentNames(): array
    {
        if (!$this->target_departments) {
            return [];
        }
        
        return Department::whereIn('id', $this->target_departments)
            ->pluck('name')
            ->toArray();
    }
}
