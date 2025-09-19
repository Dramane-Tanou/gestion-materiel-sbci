<?php
namespace App\Http\Controllers;

use App\Models\MaterielAjout;
use Illuminate\Http\Request;
use App\Models\Historique;

class MaterielAjoutController extends Controller
{
    public function index()
    {
        $materiels = MaterielAjout::all();
        return view('materiel_ajout.index', compact('materiels'));
    }

    public function create()
    {
        return view('materiel_ajout.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom'          => 'required|string|max:255',
            'type'         => 'required|string|max:255',
            'numero_serie' => 'required|string|unique:materiel_ajout,numero_serie',
            'date_ajout'   => 'required|date',
            'quantite'     => 'required|integer|min:1',
        ]);

        $materiel = MaterielAjout::create($request->all());

        $user = auth()->check() ? auth()->user()->email : 'admin_local';

        Historique::create([
            'action'        => 'Ajout',
            'materiel_nom'  => $materiel->nom,
            'materiel_type' => $materiel->type,
            'quantite'      => $materiel->quantite,
            'utilisateur'   => $user,
        ]);

        return redirect()->route('materiel_ajout.index')->with('success', 'Matériel ajouté avec succès.');
    }

    public function edit($id)
    {
        $materiel = MaterielAjout::findOrFail($id);
        return view('materiel_ajout.edit', compact('materiel'));
    }

    public function update(Request $request, $id)
    {
        $materiel = MaterielAjout::findOrFail($id);

        $request->validate([
            'nom'          => 'required|string|max:255',
            'type'         => 'required|string|max:255',
            'numero_serie' => 'required|string|unique:materiel_ajout,numero_serie,' . $materiel->id,
            'date_ajout'   => 'required|date',
            'quantite'     => 'required|integer|min:1',
        ]);

        $materiel->update($request->all());

        $user = auth()->check() ? auth()->user()->email : 'admin_local';

        Historique::create([
            'action'        => 'Modification',
            'materiel_nom'  => $materiel->nom,
            'materiel_type' => $materiel->type,
            'quantite'      => $materiel->quantite,
            'utilisateur'   => $user,
        ]);

        return redirect()->route('materiel_ajout.index')->with('success', 'Matériel modifié avec succès.');
    }

    public function destroy($id)
    {
        $materiel = MaterielAjout::findOrFail($id);
        $user = auth()->check() ? auth()->user()->email : 'admin_local';

        Historique::create([
            'action'        => 'Suppression',
            'materiel_nom'  => $materiel->nom,
            'materiel_type' => $materiel->type,
            'quantite'      => $materiel->quantite,
            'utilisateur'   => $user,
        ]);

        $materiel->delete();

        return redirect()->route('materiel_ajout.index')->with('success', 'Matériel supprimé avec succès.');
    }
}
