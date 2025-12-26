<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Module extends Model
{
    protected $fillable = ['filiere_id', 'code', 'nom', 'description', 'semestre', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function filiere(): BelongsTo
    {
        return $this->belongsTo(Filiere::class);
    }

    public function matieres(): HasMany
    {
        return $this->hasMany(Matiere::class);
    }

    public function getVolumeHoraireTotalAttribute(): int
    {
        return $this->matieres->sum(fn($m) => $m->volume_horaire_cours + $m->volume_horaire_tp);
    }

    public function scopeActif($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeSemestre($query, $semestre)
    {
        return $query->where('semestre', $semestre);
    }
}
