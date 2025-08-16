<?php

namespace App\Http\Controllers;

use App\Models\Tailleur;
use Illuminate\Http\Request;

class TailleurController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $tailleurs = Tailleur::latest()->paginate(10);
        return view('tailleurs.index', compact('tailleurs'));
    }

    public function create()
    {
        // Retourne la vue pour créer un tailleur
        return view('tailleurs.create');
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'email' => 'required|email|unique:tailleurs,email',
            'telephone' => 'nullable|string|max:20',
            'adresse' => 'nullable|string|max:255',
            'password' => 'required|string|min:6',
        ]);

        $validated['password'] = bcrypt($validated['password']);

        $tailleur = Tailleur::create($validated);

        return redirect()->route('tailleurs.index')->with('success', 'Tailleur créé avec succès');
    }

    public function show($id)
    {
        $tailleur = Tailleur::findOrFail($id);
        return $tailleur;
    }

    // Méthode pour afficher le formulaire d'édition
    public function edit(Tailleur $tailleur)
    {
        // On renvoie la vue edit en passant le tailleur
        return view('tailleurs.edit', compact('tailleur'));
    }


    // public function update(Request $request, $id)
    // {
    //     $tailleur = Tailleur::findOrFail($id);

    //     $validated = $request->validate([
    //         'nom' => 'sometimes|required|string|max:255',
    //         'email' => 'sometimes|required|email|unique:tailleurs,email,' . $id,
    //         'telephone' => 'nullable|string|max:20',
    //         'adresse' => 'nullable|string|max:255',
    //         'password' => 'nullable|string|min:6',
    //     ]);

    //     if (isset($validated['password'])) {
    //         $validated['password'] = bcrypt($validated['password']);
    //     }

    //     $tailleur->update($validated);

    //     return redirect()->route('tailleurs.index')->with('success', 'Tailleur mis à jour avec succès');
    // }

    public function update(Request $request, $id)
{
    $tailleur = Tailleur::findOrFail($id);

    // Validation des champs
    $validated = $request->validate([
        'nom' => 'sometimes|required|string|max:255',
        'email' => 'sometimes|required|email|unique:tailleurs,email,' . $id,
        'telephone' => 'nullable|string|max:20',
        'adresse' => 'nullable|string|max:255',
        'password' => 'nullable|string|min:6',
    ]);

    // Mettre à jour le mot de passe seulement si un nouveau mot de passe est fourni
    if (!empty($validated['password'])) {
        $validated['password'] = bcrypt($validated['password']);
    } else {
        unset($validated['password']); // ne pas toucher au mot de passe existant
    }

    // Mise à jour du tailleur
    $tailleur->update($validated);

    return redirect()->route('tailleurs.index')->with('success', 'Tailleur mis à jour avec succès');
}


    public function destroy($id)
    {
        $tailleur = Tailleur::findOrFail($id);
        $tailleur->delete();

        return redirect()->route('tailleurs.index')->with('success', 'Tailleur supprimé avec succès');
    }
}
