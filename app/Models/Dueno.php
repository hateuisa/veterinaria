<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Dueno extends Model
{
    protected $table = 'duenos';

    protected $fillable = ['nombre', 'telefono'];

    public function mascotas(): HasMany
    {
        return $this->hasMany(Mascota::class);
    }
}
