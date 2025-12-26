<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Matiere extends Model
{
    protected $fillable = ['module_id', 'code', 'nom', 'description', 'volume_horaire_cours', 'volume_horaire_tp', 'coefficient', 'is_active'];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'volume_horaire_cours' => 'integer',
            'volume_horaire_tp' => 'integer',
            'coefficient' => 'integer',
        ];
    }

    public function module(): BelongsTo
    {
        return $this->belongsTo(Module::class);
    }

    public function affectations(): HasMany
    {
        return $this->hasMany(Affectation::class);
    }

    public function cahiersDeTexte(): HasManyThrough
    {
        return $this->hasManyThrough(CahierDeTexte::class, Affectation::class);
    }

    public function getVolumeHoraireTotalAttribute(): int
    {
        return $this->volume_horaire_cours + $this->volume_horaire_tp;
    }

    public function scopeActif($query)
    {
        return $query->where('is_active', true);
    }
}
