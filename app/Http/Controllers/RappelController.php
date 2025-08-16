<?php

namespace App\Http\Controllers;

use App\Models\Rappel;
use App\Models\Client;
use Illuminate\Http\Request;
use App\Models\Commande;

class RappelController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function create()
    {
        $clients = Client::all();
        $commandes = collect(); // vide par défaut

        return view('rappels.create', compact('clients', 'commandes'));
        }
    public function index()
    {
        $rappels = Rappel::with('client')->latest()->paginate(15);
        return view('rappels.index', compact('rappels'));
    }

    public function store(Request $request)
    {
        
        $validated = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'commande_id' => 'required|exists:commandes,id',
            'type' => 'required|string|max:50',
            'date_rappel' => 'required|date|after:now',
            'message' => 'nullable|string|max:500',
            'statut' => 'nullable|string|in:en_attente,envoye,annule',
        ]);
        
        
    // Trouver la commande du client (par exemple la plus récente)
    $commande = Commande::where('client_id', $validated['client_id'])
    ->latest()
    ->first();

    if (!$commande) {
    return back()->withErrors(['client_id' => 'Ce client n\'a pas de commande.']);
    }

    // Affecter commande_id automatiquement
    $validated['commande_id'] = $commande->id;
        $validated['statut'] = $validated['statut'] ?? 'en_attente';
        
        Rappel::create($validated);
        

        $rappel = Rappel::create($validated);

        return redirect()->route('rappels.index')
            ->with('success', 'Rappel créé avec succès.');
    }


    
    public function edit(Rappel $rappel)
    {
        $clients = Client::all();
        return view('rappels.edit', compact('rappel', 'clients'));
    }
    public function update(Request $request, $id)
    {
        $rappel = Rappel::findOrFail($id);

        $validated = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'type' => 'required|string|max:50',
            'date_rappel' => 'required|date',
            'message' => 'nullable|string|max:500',
            'statut' => 'required|string|in:en_attente,envoye,annule',
        ]);

        $rappel->update($validated);

        return redirect()->route('rappels.index')
            ->with('success', 'Rappel mis à jour avec succès.');
    }

    public function destroy($id)
    {
        $rappel = Rappel::findOrFail($id);
        $rappel->delete();

        return redirect()->route('rappels.index')
            ->with('success', 'Rappel supprimé avec succès.');
    }

    // RappelController.php
public function createForClient($clientId)
{
    $client = Client::findOrFail($clientId);
    $commandes = $client->commandes; // toutes les commandes de ce client

    return view('rappels.create', compact('client', 'commandes'));
}

public function commandesDuClient($clientId)
{
    $client = Client::with('commandes')->find($clientId);

    if (!$client) {
        return response()->json([], 404);
    }

    return response()->json($client->commandes);
}




    public function config()
    {
        return view('rappels.config');
    }

    public function saveConfig(Request $request)
    {
        $validated = $request->validate([
            'rappel_essayage' => 'required|integer|min:1|max:30',
            'rappel_livraison' => 'required|integer|min:1|max:30',
            'rappel_retouche' => 'required|integer|min:1|max:30',
            'notifications_email' => 'boolean',
            'notifications_sms' => 'boolean',
        ]);

        // Ici vous pouvez sauvegarder la configuration dans la base de données
        // ou dans un fichier de configuration

        return redirect()->route('rappels.config')
            ->with('success', 'Configuration sauvegardée avec succès.');
    }
    public function show($id)
    {
        $rappel = \App\Models\Rappel::findOrFail($id);
        return view('rappels.show', compact('rappel'));
    }
    
}
