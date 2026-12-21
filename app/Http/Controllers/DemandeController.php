<?php

namespace App\Http\Controllers;

use App\Models\Demande;
use App\Models\Formation;
use Illuminate\Http\Request;

class DemandeController extends Controller
{
    // Afficher toutes les demandes
    public function index(Request $request)
    {
        $statut = $request->statut;

        $demandes = Demande::where('statut', 'LIKE', "%$statut%")->get();

        return view('demande.listeDemandes', compact('demandes', 'statut'));
    }

    // Afficher le formulaire d'ajout
    public function create()
    {
        $formations = Formation::all();

        return view('demande.ajouterDemande', compact('formations'));
    }

    // Enregistrer une demande
    public function store(Request $request)
    {
        $data = $request->validate([
            'nom_complet' => 'required|string|max:255',
            'date_demande' => 'required|date',
            'statut' => 'required|string',
            'id_formation' => 'required|exists:formations,id',
        ]);

        Demande::create($data);

        return redirect()->route('demandes')
            ->with('success', 'Demande ajoutée avec succès.');
    }

    // Afficher une demande
    public function show(Demande $demande)
    {
        $demande->load('formation');

        return view('demande.showDemande', compact('demande'));
    }

    // Afficher le formulaire de modification
    public function edit(Demande $demande)
    {
        $formations = Formation::all();

        return view('demande.modifierDemande', compact('demande', 'formations'));
    }

    // Modifier une demande
    public function update(Request $request, Demande $demande)
    {
        $data = $request->validate([
            'nom_complet' => 'required|string|max:255',
            'date_demande' => 'required|date',
            'statut' => 'required|string',
            'id_formation' => 'required|exists:formations,id',
        ]);

        $demande->update($data);

        return redirect()->route('demandes')
            ->with('success', 'Demande modifiée avec succès.');
    }

    // Supprimer une demande
    public function destroy(Demande $demande)
    {
        $demande->delete();

        return redirect()->route('demandes')
            ->with('success', 'Demande supprimée avec succès.');
    }
}
