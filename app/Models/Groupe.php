<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Groupe extends Model
{
    protected $fillable = ['filiere_id', 'nom', 'annee_scolaire', 'effectif', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean', 'effectif' => 'integer'];
    }

    public function filiere(): BelongsTo
    {
        return $this->belongsTo(Filiere::class);
    }

    public function affectations(): HasMany
    {
        return $this->hasMany(Affectation::class);
    }

    public function cahiersDeTexte(): HasManyThrough
    {
        return $this->hasManyThrough(CahierDeTexte::class, Affectation::class);
    }

    public function getNomCompletAttribute(): string
    {
        return $this->filiere ? "{$this->filiere->code} - {$this->nom}" : $this->nom;
    }

    public function scopeActif($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeAnneeScolaire($query, $annee)
    {
        return $query->where('annee_scolaire', $annee);
    }
}
