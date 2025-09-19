<?php

namespace App\Http\Controllers;

use App\Models\Materiel;

use App\Models\Employe;
use App\Models\Historique;
use App\Models\MaterielAjout;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use App\Models\FicheSuivi;


class MaterielController extends Controller
{
   public function index()
{
    $materiels = Materiel::with(['employe', 'materielAjout'])->get();

    foreach ($materiels as $materiel) {
        $qrContent = "Nom: {$materiel->nom}\n";
        $qrContent .= "Type: {$materiel->type}\n";
        $qrContent .= "Numéro série: {$materiel->numero_serie}\n";
        $qrContent .= "Affecté à: " . ($materiel->employe ? $materiel->employe->nom_complet : 'Aucun') . "\n";
        $qrContent .= "Date affectation: " . ($materiel->date_affectation
                        ? $materiel->date_affectation->format('d/m/Y')
                        : 'Aucune');

        // Génération du QR code en format SVG
        $materiel->qr_svg = QrCode::format('svg')
            ->size(250)
            ->margin(2)
            ->errorCorrection('H')
            ->generate($qrContent);
    }

    return view('materiels.index', compact('materiels'));
}

    public function create()
    {
        $employes = Employe::all();
        $nomsMateriel = MaterielAjout::distinct()->pluck('nom');
        $typesMateriel = MaterielAjout::distinct()->pluck('type');

        return view('materiels.create', compact('employes', 'nomsMateriel', 'typesMateriel'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            'numero_serie' => 'required|string:materiels,numero_serie',
            'employe_id' => 'nullable|exists:employes,id',
            'date_affectation' => 'nullable|date',
        ]);

        DB::beginTransaction();

        try {
            $materielSource = MaterielAjout::where('nom', $request->nom)
                ->where('type', $request->type)
                ->where('numero_serie', $request->numero_serie)
                ->lockForUpdate()
                ->first();

            if (!$materielSource) {
                return back()->withInput()->with('error', 'Le matériel source n’existe pas.');
            }

            if ($materielSource->quantite < 1) {
                return back()->withInput()->with('error', 'Impossible d’affecter ce matériel : stock épuisé.');
            }

            $materielSource->decrement('quantite');

            $materiel = Materiel::create([
                'nom' => $request->nom,
                'type' => $request->type,
                'numero_serie' => $request->numero_serie,
                'employe_id' => $request->employe_id,
                'date_affectation' => $request->date_affectation,
            ]);

            $materiel->load('employe');
            $materiel->save();

            Historique::create([
                'action' => $request->employe_id ? 'Attribution' : 'Ajout',
                'materiel_nom' => $materiel->nom,
                'materiel_type' => $materiel->type,
                'employe_nom' => $materiel->employe ? $materiel->employe->nom_complet : null,
                'utilisateur' => Auth::user()->email ?? 'Système',
            ]);

            if ($materielSource->quantite <= 2) {
                Session::flash('warning', "⚠️ Attention : le stock disponible est faible ({$materielSource->quantite} restant(s)) !");
            }

            DB::commit();

            return redirect()->route('materiels.index')->with('success', 'Matériel ajouté et affecté avec QR Code.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Erreur lors de l’enregistrement : ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $materiel = Materiel::findOrFail($id);
        $employes = Employe::all();
        $nomsMateriel = MaterielAjout::distinct()->pluck('nom');
        $typesMateriel = MaterielAjout::distinct()->pluck('type');

        return view('materiels.edit', compact('materiel', 'employes', 'nomsMateriel', 'typesMateriel'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            'employe_id' => 'nullable|exists:employes,id',
            'date_affectation' => 'nullable|date',
        ]);

        $materiel = Materiel::findOrFail($id);

        if ($materiel->employe_id && $materiel->employe_id != $request->employe_id) {
            return back()->with('error', 'Ce matériel est déjà affecté à un employé et ne peut pas être réaffecté.');
        }

        $materiel->nom = $request->nom;
        $materiel->type = $request->type;

        if (!$materiel->employe_id) {
            $materiel->employe_id = $request->employe_id;
            $materiel->date_affectation = $request->date_affectation;
        }

        $materiel->save();
        $materiel->load('employe');

        Historique::create([
            'action' => 'Modification',
            'materiel_nom' => $materiel->nom,
            'materiel_type' => $materiel->type,
            'employe_nom' => $materiel->employe ? $materiel->employe->nom_complet : null,
            'utilisateur' => Auth::user()->email ?? 'Système',
        ]);

        $materielSource = MaterielAjout::where('nom', $materiel->nom)
            ->where('type', $materiel->type)
            ->first();

        if ($materielSource && $materielSource->quantite <= 2) {
            Session::flash('warning', "⚠️ Attention : le stock disponible est faible ({$materielSource->quantite} restant(s)) !");
        }

        return redirect()->route('materiels.index')->with('success', 'Matériel modifié avec succès.');
    }

    public function destroy($id)
    {
        $materiel = Materiel::with('employe')->findOrFail($id);

        Historique::create([
            'action' => 'Suppression',
            'materiel_nom' => $materiel->nom,
            'materiel_type' => $materiel->type,
            'employe_nom' => $materiel->employe ? $materiel->employe->nom_complet : null,
            'utilisateur' => Auth::user()->email ?? 'Système',
        ]);

        $materiel->delete();

        return redirect()->route('materiels.index')->with('success', 'Matériel supprimé avec succès.');
    }

    public function quantiteDisponible(Request $request)
    {
        $materiel = MaterielAjout::where('nom', $request->nom)
            ->where('type', $request->type)
            ->first();

        return response()->json(['quantite' => $materiel ? $materiel->quantite : 0]);
    }
}
