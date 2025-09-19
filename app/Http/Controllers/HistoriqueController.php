<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use App\Models\Historique;
use Illuminate\Http\Request;

class HistoriqueController extends Controller
{
  public function index(Request $request)
{
    $query = Historique::query();

    // Si ?tous=1 n’est PAS passé, on filtre par l’utilisateur connecté
    if (!$request->has('tous') && Auth::check()) {
        $query->where('utilisateur', Auth::user()->email);
    }

    // Plage de dates
    if ($request->filled('date_debut') && $request->filled('date_fin')) {
        $query->whereBetween('date_action', [$request->date_debut, $request->date_fin]);
    }

    $historiques = $query->orderBy('date_action', 'desc')->get();

    return view('historique.index', compact('historiques'));
}


}
