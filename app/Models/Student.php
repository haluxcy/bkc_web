<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['dojo_id', 'belt_id', 'nia', 'nama_lengkap', 'tempat_lahir', 'tanggal_lahir', 'jenis_kelamin', 'status'])]
class Student extends Model
{
    use HasFactory;

    public function dojo(): BelongsTo { return $this->belongsTo(Dojo::class, 'dojo_id'); }
    public function belt(): BelongsTo { return $this->belongsTo(Belt::class, 'belt_id'); }
    public function uktRegistrations(): HasMany { return $this->hasMany(UktRegistration::class, 'student_id'); }

    protected function casts(): array { return ['tanggal_lahir' => 'date']; }
}