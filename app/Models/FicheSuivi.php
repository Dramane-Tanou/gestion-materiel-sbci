<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FicheSuivi extends Model
{
    use HasFactory;

    protected $table = 'fiches_suivi';

    protected $fillable = [
        'materiel_id',
        'designation',
        'quantite',
        'rechange',
        'montant',
        'technicien',
        'date_intervention',
    ];

    public function materiel()
    {
        return $this->belongsTo(MaterielAjout::class, 'materiel_id');
    }
 

}
