<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index()
    {
        // Liste des clients du plus récent au plus ancien
        $clients = Client::with('tailleur')->latest()->paginate(15);
        return view('clients.index', compact('clients'));
    }

    public function create()
    {
        $tailleurs = \App\Models\Tailleur::latest()->get();
        return view('clients.create', compact('tailleurs'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tailleur_id' => 'required|exists:tailleurs,id',
            'nom' => 'required|string|max:255',
            'prenom' => 'nullable|string|max:255',
            'telephone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'adresse' => 'nullable|string|max:500',
            'date_naissance' => 'nullable|date',
        ]);

        Client::create($validated);

        return redirect()->route('clients.index')
            ->with('success', 'Client créé avec succès.');
    }

    public function show($id)
    {
        $client = Client::with(['tailleur', 'mesures'])->findOrFail($id);
        return view('clients.show', compact('client'));
    }

    public function edit($id)
    {
        $client = Client::findOrFail($id);
        $tailleurs = \App\Models\Tailleur::latest()->get();
        return view('clients.edit', compact('client', 'tailleurs'));
    }

    public function update(Request $request, $id)
    {
        $client = Client::findOrFail($id);

        $validated = $request->validate([
            'tailleur_id' => 'required|exists:tailleurs,id',
            'nom' => 'required|string|max:255',
            'prenom' => 'nullable|string|max:255',
            'telephone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'adresse' => 'nullable|string|max:500',
            'date_naissance' => 'nullable|date',
        ]);

        $client->update($validated);

        return redirect()->route('clients.index')
            ->with('success', 'Client mis à jour avec succès.');
    }

    public function destroy($id)
    {
        $client = Client::findOrFail($id);
        $client->delete();

        return redirect()->route('clients.index')
            ->with('success', 'Client supprimé avec succès.');
    }

    public function commandes($id)
    {
        $client = Client::findOrFail($id);
        $commandes = $client->commandes()->with('tailleur')->latest()->paginate(15);
        
        return view('commandes.index', compact('client', 'commandes'));
    }

    public function mesures($id)
    {
        $client = Client::findOrFail($id);
        $mesures = $client->mesures()->latest()->paginate(15);
        
        return view('clients.mesures', compact('client', 'mesures'));
    }

    // Méthodes API
    public function apiCommandes($id)
    {
        $client = Client::findOrFail($id);
        $commandes = $client->commandes()->with('tailleur')->latest()->paginate(15);
        
        return response()->json($commandes);
    }

    public function apiMesures($id)
    {
        $client = Client::findOrFail($id);
        $mesures = $client->mesures()->latest()->paginate(15);
        
        return response()->json($mesures);
    }

    public function apiStats()
    {
        $stats = [
            'total' => Client::count(),
            'nouveaux_ce_mois' => Client::whereMonth('created_at', now()->month)->count(),
            'par_tailleur' => Client::with('tailleur')
                ->selectRaw('tailleur_id, count(*) as total')
                ->groupBy('tailleur_id')
                ->get(),
        ];

        return response()->json($stats);
    }

    public function clientDashboard()
    {
        // données spécifiques au client
        return view('clients/dashboard'); 
    }
}

