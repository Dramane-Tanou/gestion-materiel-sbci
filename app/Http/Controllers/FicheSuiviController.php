<?php

namespace App\Http\Controllers;

use App\Models\FicheSuivi;
use App\Models\MaterielAjout;
use Illuminate\Http\Request;

class FicheSuiviController extends Controller
{
    /**
     * Afficher toutes les fiches de suivi regroupées par matériel
     */
    public function all(Request $request)
{
    $query = FicheSuivi::with('materiel');

    // Filtre par technicien
    if ($request->filled('technicien')) {
        $query->where('technicien', 'LIKE', '%' . $request->technicien . '%');
    }

    // Filtre par date
    if ($request->filled('date_intervention')) {
        $query->whereDate('date_intervention', $request->date_intervention);
    }

    // On trie toujours du plus récent au plus ancien
    $fiches = $query->orderBy('date_intervention', 'desc')->get();

    // Récupérer les techniciens distincts pour la liste déroulante
    $techniciens = FicheSuivi::select('technicien')->distinct()->pluck('technicien');

    return view('fiches_suivi.all', compact('fiches', 'techniciens'));
}



public function selectMateriel()
{
    $materiels = \App\Models\MaterielAjout::all(); // Tous les matériels
    return view('fiches_suivi.select_materiel', compact('materiels'));
}


    
  

    /**
     * Formulaire de création d'une fiche de suivi pour un matériel
     */
    public function create($materiel_id)
    {
        $materiel = MaterielAjout::findOrFail($materiel_id);
        return view('fiches_suivi.create', compact('materiel'));
    }

    /**
     * Enregistrer une fiche de suivi
     */
   public function store(Request $request, $materiel_id)
{
    $request->validate([
        'designation' => 'required|string|max:255',
        'quantite' => 'required|integer|min:1',
        'rechange' => 'required|in:Oui,Non',
        'montant' => 'nullable|numeric|min:0',
        'technicien' => 'required|string|max:255',
        'date_intervention' => 'required|date',
    ]);

    FicheSuivi::create([
        'materiel_id' => $materiel_id,
        'designation' => $request->designation,
        'quantite' => $request->quantite,
        'rechange' => $request->rechange,
        'montant' => $request->montant,
        'technicien' => $request->technicien,
        'date_intervention' => $request->date_intervention,
    ]);

    return redirect()->route('fiches_suivi.all')->with('success', 'Fiche de suivi ajoutée.');
}

    /**
     * Formulaire de modification
     */
    public function edit($materiel_id, $fiche_id)
    {
        $materiel = MaterielAjout::findOrFail($materiel_id);
        $fiche = FicheSuivi::findOrFail($fiche_id);

        return view('fiches_suivi.edit', compact('materiel', 'fiche'));
    }

    /**
     * Mettre à jour une fiche
     */
   public function update(Request $request, $materiel_id, $fiche_id)
{
    $fiche = FicheSuivi::findOrFail($fiche_id);

    $request->validate([
        'designation' => 'required|string|max:255',
        'quantite' => 'required|integer|min:1',
        'rechange' => 'required|in:Oui,Non',
        'montant' => 'nullable|numeric|min:0',
        'technicien' => 'required|string|max:255',
        'date_intervention' => 'required|date',
    ]);

    $fiche->update($request->all());

    return redirect()->route('fiches_suivi.all')->with('success', 'Fiche mise à jour.');
}

public function destroy($materiel_id, $fiche_id)
{
    $fiche = FicheSuivi::findOrFail($fiche_id);
    $fiche->delete();

    return redirect()->route('fiches_suivi.all')->with('success', 'Fiche supprimée.');
}

}
