<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MaterielAjout extends Model
{
    use HasFactory;

    protected $table = 'materiel_ajout';

    protected $fillable = [
        'nom',
        'type',
        'date_ajout',
        'quantite',
        'numero_serie',
    ];

    /**
     * Relation : un matériel peut avoir plusieurs fiches de suivi
     */
    public function fichesSuivi()
    {
        return $this->hasMany(FicheSuivi::class, 'materiel_id');
    }
}
