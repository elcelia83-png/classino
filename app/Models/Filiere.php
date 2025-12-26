<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Filiere extends Model
{
    protected $fillable = ['code', 'nom', 'description', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function groupes(): HasMany
    {
        return $this->hasMany(Groupe::class);
    }

    public function modules(): HasMany
    {
        return $this->hasMany(Module::class);
    }

    public function getTotalEtudiantsAttribute(): int
    {
        return $this->groupes()->where('is_active', true)->sum('effectif');
    }

    public function scopeActif($query)
    {
        return $query->where('is_active', true);
    }
}
