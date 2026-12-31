<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UktRegistration extends Model
{
    protected $fillable = [
        'ukt_period_id',
        'ukt_invoice_id',
        'student_id',
        'belt_awal_id',
        'belt_target_id',
        'biaya',
        'status_lulus',
    ];

    public function period(): BelongsTo
    {
        return $this->belongsTo(UktPeriod::class, 'ukt_period_id');
    }

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(UktInvoice::class, 'ukt_invoice_id');
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    public function beltAwal(): BelongsTo
    {
        return $this->belongsTo(Belt::class, 'belt_awal_id');
    }

    public function targetBelt(): BelongsTo
    {
        return $this->belongsTo(Belt::class, 'belt_target_id');
    }

    public function beltTarget(): BelongsTo
    {
        return $this->targetBelt();
    }
}