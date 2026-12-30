<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nama_sabuk', 'urutan', 'biaya_ukt'])]
class Belt extends Model
{
    use HasFactory;

    public function students(): HasMany { return $this->hasMany(Student::class, 'belt_id'); }

    protected function casts(): array { return ['urutan' => 'integer', 'biaya_ukt' => 'integer']; }
}