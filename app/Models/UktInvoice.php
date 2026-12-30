<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['no_invoice', 'ukt_period_id', 'dojo_id', 'user_id', 'total_peserta', 'total_tagihan', 'status', 'bukti_bayar', 'verified_by', 'verified_at'])]
class UktInvoice extends Model
{
    use HasFactory;

    public function period(): BelongsTo
    {
        return $this->belongsTo(UktPeriod::class, 'ukt_period_id');
    }

    public function uktPeriod(): BelongsTo
    {
        return $this->period();
    }

    public function dojo(): BelongsTo
    {
        return $this->belongsTo(Dojo::class, 'dojo_id');
    }

    public function pelatih(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(UktRegistration::class, 'ukt_invoice_id');
    }

    protected function casts(): array
    {
        return [
            'total_peserta' => 'integer',
            'total_tagihan' => 'integer',
            'verified_at' => 'datetime',
        ];
    }
}