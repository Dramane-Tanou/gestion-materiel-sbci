<?php

namespace App\Http\Controllers;

use App\Models\Employe;
use App\Models\Historique;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Materiel;

class EmployeController extends Controller
{
    public function index()
    {
        $employes = Employe::all();
        return view('employes.index', compact('employes'));
    }

    public function create()
    {
        return view('employes.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom_complet' => 'required',
            'email' => 'nullable|email|unique:employes',
        ]);

        $employe = Employe::create($request->all());

        // 🔁 Historique : Ajout
        Historique::create([
            'action' => 'Ajout',
            'materiel_nom' => 'N/A',
            'materiel_type' => 'N/A',
            'employe_nom' => $employe->nom_complet,
            'utilisateur' => Auth::user()->email ?? 'Système',
        ]);

        return redirect()->route('employes.index')->with('success', 'Unité/employé ajouté avec succès.');
    }

    public function edit($id)
    {
        $employe = Employe::findOrFail($id);
        return view('employes.edit', compact('employe'));
    }

    public function update(Request $request, $id)
    {
        $employe = Employe::findOrFail($id);
        $employe->update($request->all());

        // 🔁 Historique : Modification
        Historique::create([
            'action' => 'Modification',
            'materiel_nom' => '-',
            'materiel_type' => '-',
            'employe_nom' => $employe->nom_complet,
            'utilisateur' => Auth::user()->email ?? 'Système',
        ]);

        return redirect()->route('employes.index')->with('success', 'Unité mis à jour.');
    }

 public function destroy($id)
{
    $employe = Employe::findOrFail($id);

    // Supprimer les matériels affectés à cet employé (affectations supprimées par suppression du matériel)
    Materiel::where('employe_id', $employe->id)->delete();

    // 🔁 Historique : Suppression
    Historique::create([
        'action' => 'Suppression',
        'materiel_nom' => '-',
        'materiel_type' => '-',
        'employe_nom' => $employe->nom_complet,
        'utilisateur' => Auth::user()->email ?? 'Système',
    ]);

    // Supprimer l'employé
    $employe->delete();

    return redirect()->route('employes.index')->with('success', 'Unités et matériels affectés supprimés.');
}

}
