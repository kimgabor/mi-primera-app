<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Categoria extends Model
{
    protected $fillable = ['nombre', 'descripcion'];

    public function posts(): HasMany
    {
        return $this->hasMany(Posts::class, 'categoria_id');
    }

    public function contactos(): HasMany
    {
        return $this->hasMany(Contacto::class, 'categoria_id');
    }
}