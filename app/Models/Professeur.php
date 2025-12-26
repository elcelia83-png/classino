<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Professeur extends Authenticatable
{
    use HasApiTokens;

    protected $table = 'professeurs';

    protected $fillable = ['nom', 'prenom', 'email', 'password', 'telephone', 'specialite', 'is_active'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return ['password' => 'hashed', 'is_active' => 'boolean'];
    }

    public function getNomCompletAttribute(): string
    {
        return "{$this->prenom} {$this->nom}";
    }

    public function affectations(): HasMany
    {
        return $this->hasMany(Affectation::class);
    }

    public function cahiersDeTexte(): HasManyThrough
    {
        return $this->hasManyThrough(CahierDeTexte::class, Affectation::class);
    }

    public function getMatieres()
    {
        return Matiere::whereIn('id', $this->affectations()->where('is_active', true)->pluck('matiere_id'))->get();
    }

    public function getGroupes()
    {
        return Groupe::whereIn('id', $this->affectations()->where('is_active', true)->pluck('groupe_id'))->get();
    }

    public function getFilieres()
    {
        $groupeIds = $this->affectations()->where('is_active', true)->pluck('groupe_id');
        return Filiere::whereHas('groupes', fn($q) => $q->whereIn('id', $groupeIds))->get();
    }

    public function scopeActif($query)
    {
        return $query->where('is_active', true);
    }
}
