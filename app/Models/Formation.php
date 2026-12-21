<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Formation extends Model
{
    protected $fillable = [
        'titre',
        'description',
        'prix',
        'duree',
    ];

    public function demande()
    {
        return $this->hasMany(Demande::class, 'id_formation');
    }
}
