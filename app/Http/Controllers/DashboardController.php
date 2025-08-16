<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Client;
use App\Models\Commande;
use App\Models\Mesure;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        // Statistiques pour le tableau de bord
        $stats = [
            'total_clients' => Client::count(),
            'total_commandes' => Commande::count(),
            'total_tailleurs' => \App\Models\Tailleur::count(), // ⚠️ ajouter
            'commandes_en_cours' => Commande::where('statut', 'en_cours')->count(),
            'commandes_terminees' => Commande::where('statut', 'terminee')->count(),
            'recent_commandes' => Commande::with('client')->latest()->take(5)->get(),
            'recent_clients' => Client::latest()->take(5)->get(),
        ];
    
        return view('dashboard.index', compact('stats'));
    }
    
    // public function index()
    // {
    //     // Statistiques pour le tableau de bord
    //     $stats = [
    //         'total_clients' => Client::count(),
    //         'total_commandes' => Commande::count(),
    //         'commandes_en_cours' => Commande::where('statut', 'en_cours')->count(),
    //         'commandes_terminees' => Commande::where('statut', 'terminee')->count(),
    //         'recent_commandes' => Commande::with('client')->latest()->take(5)->get(),
    //         'recent_clients' => Client::latest()->take(5)->get(),
    //     ];

    //     return view('dashboard.admin', compact('stats'));
    // }

    // Méthodes API
    public function apiIndex()
    {
        $stats = [
            'total_clients' => Client::count(),
            'total_commandes' => Commande::count(),
            'commandes_en_cours' => Commande::where('statut', 'en_cours')->count(),
            'commandes_terminees' => Commande::where('statut', 'terminee')->count(),
            'recent_commandes' => Commande::with('client')->latest()->take(5)->get(),
            'recent_clients' => Client::latest()->take(5)->get(),
        ];

        return response()->json($stats);
    }

    public function apiStats()
    {
        $stats = [
            'total_clients' => Client::count(),
            'total_commandes' => Commande::count(),
            'commandes_en_cours' => Commande::where('statut', 'en_cours')->count(),
            'commandes_terminees' => Commande::where('statut', 'terminee')->count(),
            'commandes_annulees' => Commande::where('statut', 'annulee')->count(),
            'total_mesures' => Mesure::count(),
            'chiffre_affaires' => Commande::where('statut', 'terminee')->sum('montant'),
        ];

        return response()->json($stats);
    }

    public function adminDashboard()
    {
        // Statistiques avancées pour les admins
        $stats = [
            'total_clients' => Client::count(),
            'total_commandes' => Commande::count(),
            'total_tailleurs' => \App\Models\Tailleur::count(),
            'commandes_en_cours' => Commande::where('statut', 'en_cours')->count(),
            'commandes_terminees' => Commande::where('statut', 'terminee')->count(),
            'commandes_annulees' => Commande::where('statut', 'annulee')->count(),
            'total_mesures' => Mesure::count(),
            'chiffre_affaires' => Commande::where('statut', 'terminee')->sum('montant'),
            'recent_commandes' => Commande::with('client')->latest()->take(10)->get(),
            'recent_clients' => Client::latest()->take(10)->get(),
        ];

        return view('dashboard.admin', compact('stats'));
    }
}
