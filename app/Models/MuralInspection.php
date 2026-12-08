<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class MuralInspection extends Model
{
    public const SITE_TYPES = ['Park', 'School', 'Public Market', 'Community Center'];
    public const CONDITIONS = ['Good', 'Faded', 'Peeling', 'Damaged'];

    protected $fillable = [
        'user_id', 'mural_code', 'mural_name', 'site_type', 'inspection_date',
        'condition', 'affected_area_percent', 'inspection_notes', 'follow_up_priority',
    ];

    protected $casts = ['inspection_date' => 'date'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function calculatePriority(string $condition, int $area): string
    {
        if ($condition === 'Damaged' || $area >= 50) {
            return 'Urgent';
        }
        if ($condition === 'Peeling' || $area >= 20) {
            return 'Scheduled';
        }
        return 'Routine';
    }

    public function scopeFilter(Builder $query, array $filters): Builder
    {
        return $query
            ->when($filters['site_type'] ?? null, fn ($q, $v) => $q->where('site_type', $v))
            ->when($filters['priority'] ?? null, fn ($q, $v) => $q->where('follow_up_priority', $v))
            ->when($filters['mural_code'] ?? null, fn ($q, $v) => $q->where('mural_code', $v));
    }
}