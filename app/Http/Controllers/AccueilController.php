<?php

namespace App\Http\Controllers;

use App\Models\Employe;
use App\Models\MaterielAjout;
use App\Models\Materiel;

class AccueilController extends Controller
{
    public function index()
    {
        // Nombre total d'employés
        $totalEmployes = Employe::count();

        // Nombre total de matériels ajoutés (stock actuel dans la table materiel_ajout)
        $totalMaterielsEnStock = MaterielAjout::sum('quantite');

        // Nombre total de matériels affectés
        $totalMaterielsAffectes = Materiel::count();

        // Nombre total de matériels (stock + affectés)
        $totalMateriels = $totalMaterielsEnStock + $totalMaterielsAffectes;

        // Tous les matériels (pour afficher dynamiquement les liens des fiches de suivi)
        $materiels = Materiel::all();

        return view('accueil', [
            'nombreEmployes'      => $totalEmployes,
            'nombreMateriels'     => $totalMateriels,         // Total général
            'attribuerMateriels'  => $totalMaterielsAffectes, // Affectés
            'Disponible'          => $totalMaterielsEnStock,  // Encore en stock
            'materiels'           => $materiels               // ⚡ Passage des matériels à la vue
        ]);
    }
}
