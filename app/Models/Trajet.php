<?php

namespace App\Models;

use Database\Factories\TrajetFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Trajet extends Model
{
    /** @use HasFactory<TrajetFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'ville_id',
        'titre',
        'description',
        'point_rdv',
        'prix_place',
        'places_disponibles',
        'date_depart',
        'disponible',
    ];

    protected function casts(): array
    {
        return [
            'prix_place' => 'decimal:2',
            'places_disponibles' => 'integer',
            'date_depart' => 'datetime',
            'disponible' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function ville(): BelongsTo
    {
        return $this->belongsTo(Ville::class);
    }

    public function preferences(): BelongsToMany
    {
        return $this->belongsToMany(Preference::class, 'preference_trajet');
    }

    public function scopeDisponible(Builder $query): Builder
    {
        return $query->where('disponible', true);
    }
}
