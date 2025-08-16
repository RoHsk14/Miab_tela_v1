<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Client;
use App\Models\Commande;
use App\Models\Item;

class CommandeSeeder extends Seeder
{
    public function run()
    {
        // Boucle sur les clients existants
        Client::all()->each(function ($client) {
            // Crée 2 commandes pour chaque client
            Commande::factory(2)->create(['client_id' => $client->id])->each(function ($commande) {
                // Pour chaque commande, créer 3 à 5 items
                $nombreItems = rand(3, 5);
                for ($i = 1; $i <= $nombreItems; $i++) {
                    Item::create([
                        'commande_id' => $commande->id,
                        'nom' => "Produit $i",
                        'quantite' => rand(1, 5),
                        'prix' => rand(5000, 20000),
                    ]);
                }
            });
        });
    }
}
