<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['user_id', 'nama_dojo', 'alamat', 'hari_latihan', 'jam_latihan', 'is_active'])]
class Dojo extends Model
{
    use HasFactory;

    public function pelatih(): BelongsTo { return $this->belongsTo(User::class, 'user_id'); }
    public function students(): HasMany { return $this->hasMany(Student::class, 'dojo_id'); }
    public function uktInvoices(): HasMany { return $this->hasMany(UktInvoice::class, 'dojo_id'); }

    protected function casts(): array { return ['is_active' => 'boolean']; }
}