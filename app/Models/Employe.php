<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\materiels;


class Employe extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom_complet',
        'poste',
        'departement',
        'telephone',
        'email',
        'matricule',
        'date_embauche',
    ];
    public function materiels()
{
    return $this->hasMany(Materiel::class, 'employe_id'); // adapte le nom de la clé étrangère si besoin
}

}
