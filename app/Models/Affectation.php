<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Affectation extends Model
{
    protected $fillable = ['professeur_id', 'matiere_id', 'groupe_id', 'annee_scolaire', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function professeur(): BelongsTo
    {
        return $this->belongsTo(Professeur::class);
    }

    public function matiere(): BelongsTo
    {
        return $this->belongsTo(Matiere::class);
    }

    public function groupe(): BelongsTo
    {
        return $this->belongsTo(Groupe::class);
    }

    public function cahiersDeTexte(): HasMany
    {
        return $this->hasMany(CahierDeTexte::class);
    }

    public function getTauxRemplissageAttribute(): float
    {
        if (!$this->matiere) return 0;

        $volumeTotal = $this->matiere->volume_horaire_total;
        if ($volumeTotal <= 0) return 0;

        $heuresEnregistrees = $this->cahiersDeTexte->sum('duree');
        return round(($heuresEnregistrees / $volumeTotal) * 100, 2);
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
