<?php

namespace App\Http\Controllers;

use App\Models\Formation;
use Illuminate\Http\Request;

class FormationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->search;

        $formations = Formation::where('titre', 'LIKE', "%$search%")
            ->get();

        return view('formation.listeFormations', compact('formations', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('formation.ajouterFormation');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate(
            [
                'titre' => 'required|string|max:255',
                'description' => 'required|string',
                'prix' => 'required|numeric|min:0',
                'duree' => 'required|integer|min:1',
            ],
            [
                'titre.required' => 'Le titre est obligatoire.',
                'titre.string' => 'Le titre doit être une chaîne de caractères.',
                'titre.max' => 'Le titre ne doit pas dépasser 255 caractères.',

                'description.required' => 'La description est obligatoire.',
                'description.string' => 'La description doit être un texte.',

                'prix.required' => 'Le prix est obligatoire.',
                'prix.numeric' => 'Le prix doit être un nombre.',
                'prix.min' => 'Le prix doit être supérieur ou égal à 0.',

                'duree.required' => 'La durée est obligatoire.',
                'duree.integer' => 'La durée doit être un nombre entier.',
                'duree.min' => 'La durée doit être au minimum 1.',
            ]
        );

        Formation::create($data);

        return redirect()->route('formations')
            ->with('success', 'Formation ajoutée avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Formation $formation)
    {
        $formation->load('demande');

        return view('formation.showFormation', compact('formation'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Formation $formation)
    {

        return view('formation.modifierFormation', compact('formation'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Formation $formation)
    {
        $data = $request->validate(
            [
                'titre' => 'required|string|max:255',
                'description' => 'required|string',
                'prix' => 'required|numeric|min:0',
                'duree' => 'required|integer|min:1',
            ],
            [
                'titre.required' => 'Le titre est obligatoire.',
                'titre.string' => 'Le titre doit être une chaîne de caractères.',
                'titre.max' => 'Le titre ne doit pas dépasser 255 caractères.',

                'description.required' => 'La description est obligatoire.',
                'description.string' => 'La description doit être un texte.',

                'prix.required' => 'Le prix est obligatoire.',
                'prix.numeric' => 'Le prix doit être un nombre.',
                'prix.min' => 'Le prix doit être supérieur ou égal à 0.',

                'duree.required' => 'La durée est obligatoire.',
                'duree.integer' => 'La durée doit être un nombre entier.',
                'duree.min' => 'La durée doit être au minimum 1.',
            ]
        );

        $formation->update($data);

        return redirect()->route('formations')
            ->with('success', 'Formation modifiée avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Formation $formation)
    {
        $formation->delete();

        return redirect()->route('formations')
            ->with('success', 'Formation supprimée avec succès.');
    }
}
