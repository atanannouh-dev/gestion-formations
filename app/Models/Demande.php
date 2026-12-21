<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Demande extends Model
{
    protected $fillable = [
        'nom_complet',
        'date_demande',
        'statut',
        'id_formation',
    ];

    public function formation()
    {
        return $this->belongsTo(Formation::class, 'id_formation');
    }
}
