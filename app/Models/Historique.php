<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Historique extends Model
{
    use HasFactory;
    protected $fillable = [
    'action', 'materiel_nom', 'materiel_type', 'employe_nom', 'utilisateur', 'date_action'
];

}
