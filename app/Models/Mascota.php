<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Mascota extends Model
{
    protected $fillable = ['nombre', 'especie', 'raza', 'edad', 'peso_kg', 'dueno_id'];

    protected $casts = [
        'peso_kg' => 'decimal:2',
        'edad' => 'integer',
    ];

    protected $appends = ['ficha'];

    public function dueno(): BelongsTo
    {
        return $this->belongsTo(Dueno::class);
    }

    public function scopeEspecie(Builder $query, string $especie): Builder
    {
        return $query->where('especie', $especie);
    }

    protected function nombre(): Attribute
    {
        return Attribute::make(
            set: fn (string $valor): string => trim($valor),
        );
    }

    protected function ficha(): Attribute
    {
        return Attribute::make(
            get: fn (): string => "{$this->nombre} ({$this->especie}) · {$this->peso_kg} kg",
        );
    }
}
