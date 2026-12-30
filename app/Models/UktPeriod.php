<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nama_periode', 'tanggal_ujian', 'lokasi_ujian', 'is_active'])]
class UktPeriod extends Model
{
    use HasFactory;

    public function invoices(): HasMany { return $this->hasMany(UktInvoice::class, 'ukt_period_id'); }
    public function registrations(): HasMany { return $this->hasMany(UktRegistration::class, 'ukt_period_id'); }

    protected function casts(): array { return ['tanggal_ujian' => 'date', 'is_active' => 'boolean']; }
}