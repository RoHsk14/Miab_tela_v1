<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Commande;
use App\Models\Client;
use App\Models\Tailleur;

class CommandeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $commandes = Commande::with(['client', 'tailleur'])->latest()->paginate(15);
        return view('commandes.index', compact('commandes'));
    }

    public function create()
    {
        $clients = Client::all();
        $tailleurs = Tailleur::all();
        return view('commandes.create', compact('clients', 'tailleurs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'client_id' => 'required|exists:clients,id',
            'tailleur_id' => 'required|exists:tailleurs,id',
            'date_commande' => 'required|date',
            'date_livraison' => 'required|date|after:date_commande',
            'statut' => 'required|in:en_cours,terminee,annulee',
            'montant' => 'required|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        Commande::create($request->all());

        return redirect()->route('commandes.index')
            ->with('success', 'Commande créée avec succès.');
    }

    public function show(Commande $commande)
    {
        $commande->load(['client', 'tailleur', 'items']);
        return view('commandes.show', compact('commande'));
    }

    public function edit(Commande $commande)
    {
        $clients = Client::all();
        $tailleurs = Tailleur::all();
        return view('commandes.edit', compact('commande', 'clients', 'tailleurs'));
    }

    public function update(Request $request, Commande $commande)
    {
        $request->validate([
            'client_id' => 'required|exists:clients,id',
            'tailleur_id' => 'required|exists:tailleurs,id',
            'date_commande' => 'required|date',
            'date_livraison' => 'required|date|after:date_commande',
            'statut' => 'required|in:en_cours,terminee,annulee',
            'montant' => 'required|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        $commande->update($request->all());

        return redirect()->route('commandes.index')
            ->with('success', 'Commande mise à jour avec succès.');
    }

    public function destroy(Commande $commande)
    {
        $commande->delete();

        return redirect()->route('commandes.index')
            ->with('success', 'Commande supprimée avec succès.');
    }

    public function filterByStatus($statut)
    {
        $commandes = Commande::with(['client', 'tailleur'])
            ->where('statut', $statut)
            ->latest()
            ->paginate(15);

        return view('commandes.index', compact('commandes', 'statut'));
    }

    public function filterByDate($date)
    {
        $commandes = Commande::with(['client', 'tailleur'])
            ->whereDate('date_commande', $date)
            ->latest()
            ->paginate(15);

        return view('commandes.index', compact('commandes', 'date'));
    }

    // Méthodes API
    public function apiFilterByStatus($statut)
    {
        $commandes = Commande::with(['client', 'tailleur'])
            ->where('statut', $statut)
            ->latest()
            ->paginate(15);

        return response()->json($commandes);
    }

    public function apiFilterByDate($date)
    {
        $commandes = Commande::with(['client', 'tailleur'])
            ->whereDate('date_commande', $date)
            ->latest()
            ->paginate(15);

        return response()->json($commandes);
    }

    public function apiStats()
    {
        $stats = [
            'total' => Commande::count(),
            'en_cours' => Commande::where('statut', 'en_cours')->count(),
            'terminees' => Commande::where('statut', 'terminee')->count(),
            'annulees' => Commande::where('statut', 'annulee')->count(),
            'chiffre_affaires' => Commande::where('statut', 'terminee')->sum('montant'),
            'par_mois' => Commande::selectRaw('MONTH(date_commande) as mois, COUNT(*) as total')
                ->whereYear('date_commande', now()->year)
                ->groupBy('mois')
                ->get(),
        ];

        return response()->json($stats);
    }
}
