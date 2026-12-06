<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Etiqueta extends Model
{
    protected $fillable = ['nombre', 'color'];

    public function posts(): BelongsToMany
    {
        return $this->belongsToMany(Posts::class, 'etiqueta_post', 'etiqueta_id', 'post_id');
    }
}