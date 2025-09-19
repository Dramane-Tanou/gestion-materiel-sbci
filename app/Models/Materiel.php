<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Materiel extends Model
{
    use HasFactory;

    // Autoriser le remplissage de ces colonnes lors de la création ou mise à jour
    protected $fillable = [
        'nom',
        'type',
        'numero_serie',
        'code_qr',
        'employe_id',
        'date_affectation',
    ];
    protected $dates = ['date_affectation'];


    /**
     * Relation avec l'employé auquel le matériel est attribué.
     * Chaque matériel appartient à un seul employé.
     */
    public function employe()
    {
        return $this->belongsTo(Employe::class);
    }
 
public function materielAjout()
{
    return $this->belongsTo(MaterielAjout::class);
}

  

}
