<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Client;
use App\Models\Commande;
use App\Models\Mesure;
use Illuminate\Support\Facades\Response;

class ExportController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function clients()
    {
        $clients = Client::all();
        
        $filename = 'clients_' . date('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($clients) {
            $file = fopen('php://output', 'w');
            
            // En-têtes CSV
            fputcsv($file, ['ID', 'Nom', 'Prénom', 'Email', 'Téléphone', 'Adresse', 'Date de naissance', 'Créé le']);
            
            // Données
            foreach ($clients as $client) {
                fputcsv($file, [
                    $client->id,
                    $client->nom,
                    $client->prenom,
                    $client->email,
                    $client->telephone,
                    $client->adresse,
                    $client->date_naissance,
                    $client->created_at
                ]);
            }
            
            fclose($file);
        };

        return Response::stream($callback, 200, $headers);
    }

    public function commandes()
    {
        $commandes = Commande::with(['client', 'tailleur'])->get();
        
        $filename = 'commandes_' . date('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($commandes) {
            $file = fopen('php://output', 'w');
            
            // En-têtes CSV
            fputcsv($file, ['ID', 'Client', 'Tailleur', 'Date Commande', 'Date Livraison', 'Statut', 'Montant', 'Description', 'Créé le']);
            
            // Données
            foreach ($commandes as $commande) {
                fputcsv($file, [
                    $commande->id,
                    $commande->client ? $commande->client->nom . ' ' . $commande->client->prenom : '',
                    $commande->tailleur ? $commande->tailleur->nom . ' ' . $commande->tailleur->prenom : '',
                    $commande->date_commande,
                    $commande->date_livraison,
                    $commande->statut,
                    $commande->montant,
                    $commande->description,
                    $commande->created_at
                ]);
            }
            
            fclose($file);
        };

        return Response::stream($callback, 200, $headers);
    }

    public function mesures()
    {
        $mesures = Mesure::with(['client'])->get();
        
        $filename = 'mesures_' . date('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($mesures) {
            $file = fopen('php://output', 'w');
            
            // En-têtes CSV
            fputcsv($file, ['ID', 'Client', 'Tour de poitrine', 'Tour de taille', 'Tour de hanches', 'Longueur', 'Épaules', 'Date mesure', 'Créé le']);
            
            // Données
            foreach ($mesures as $mesure) {
                fputcsv($file, [
                    $mesure->id,
                    $mesure->client ? $mesure->client->nom . ' ' . $mesure->client->prenom : '',
                    $mesure->tour_poitrine,
                    $mesure->tour_taille,
                    $mesure->tour_hanches,
                    $mesure->longueur,
                    $mesure->epaules,
                    $mesure->date_mesure,
                    $mesure->created_at
                ]);
            }
            
            fclose($file);
        };

        return Response::stream($callback, 200, $headers);
    }

    // Méthodes API
    public function apiClients()
    {
        $clients = Client::all();
        
        return response()->json([
            'clients' => $clients,
            'total' => $clients->count(),
            'export_url' => route('export.clients')
        ]);
    }

    public function apiCommandes()
    {
        $commandes = Commande::with(['client', 'tailleur'])->get();
        
        return response()->json([
            'commandes' => $commandes,
            'total' => $commandes->count(),
            'export_url' => route('export.commandes')
        ]);
    }

    public function apiMesures()
    {
        $mesures = Mesure::with(['client'])->get();
        
        return response()->json([
            'mesures' => $mesures,
            'total' => $mesures->count(),
            'export_url' => route('export.mesures')
        ]);
    }
}
