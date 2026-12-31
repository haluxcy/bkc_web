<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class UktExaminerAssignment extends Model
{
    use HasFactory;

    protected $fillable = [
        'ukt_period_id',
        'belt_id',
        'examiner_id',
        'max_students',
        'excel_path',
        'exported_at',
    ];

    protected function casts(): array
    {
        return [
            'max_students' => 'integer',
            'exported_at' => 'datetime',
        ];
    }

    public function period(): BelongsTo
    {
        return $this->belongsTo(UktPeriod::class, 'ukt_period_id');
    }

    public function belt(): BelongsTo
    {
        return $this->belongsTo(Belt::class, 'belt_id');
    }

    public function examiner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'examiner_id');
    }

    public function assessments(): HasMany
    {
        return $this->hasMany(UktAssessment::class, 'ukt_examiner_assignment_id');
    }
}