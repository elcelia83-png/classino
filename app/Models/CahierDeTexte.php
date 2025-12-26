<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class CahierDeTexte extends Model
{
    protected $table = 'cahiers_de_texte';

    protected $fillable = [
        'affectation_id', 'date_seance', 'heure_debut', 'heure_fin',
        'type_seance', 'titre_chapitre', 'contenu', 'objectifs',
        'remarques', 'jour_ferie', 'is_visible'
    ];

    protected function casts(): array
    {
        return [
            'date_seance' => 'date',
            'jour_ferie' => 'boolean',
            'is_visible' => 'boolean',
        ];
    }

    protected static function boot()
    {
        parent::boot();

        static::saving(function ($cahier) {
            if ($cahier->jour_ferie) {
                $cahier->is_visible = false;
            }
        });
    }

    public function affectation(): BelongsTo
    {
        return $this->belongsTo(Affectation::class);
    }

    public function getDureeAttribute(): float
    {
        $debut = Carbon::parse($this->heure_debut);
        $fin = Carbon::parse($this->heure_fin);
        return $fin->diffInMinutes($debut) / 60;
    }

    public function scopeVisible($query)
    {
        return $query->where('is_visible', true);
    }

    public function scopeSansJoursFeries($query)
    {
        return $query->where('jour_ferie', false);
    }

    public function scopeTypeSeance($query, $type)
    {
        return $query->where('type_seance', $type);
    }

    public function scopePeriode($query, $debut, $fin)
    {
        return $query->whereBetween('date_seance', [$debut, $fin]);
    }

    public function scopeRecent($query, $jours = 30)
    {
        return $query->where('date_seance', '>=', now()->subDays($jours));
    }
}
