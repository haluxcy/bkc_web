<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UktRegistration extends Model
{
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    public function targetBelt(): BelongsTo
    {
        return $this->belongsTo(Belt::class, 'target_belt_id');
    }

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(UktInvoice::class, 'ukt_invoice_id');
    }
}