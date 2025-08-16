<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Tailleur;
use App\Models\Client;
use App\Models\Commande;
use App\Models\Mesure;
use App\Models\Rappel;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(UsersTableSeeder::class);
        $this->call([
            CommandeSeeder::class,
        ]);
        

        // Créer un utilisateur admin
        $admin = User::create([
            'name' => 'Admin Miab Tela',
            'email' => 'admin@miabtela.com',
            'password' => Hash::make('password'),
            'role' => 'admin'
        ]);

        // Créer des tailleurs
        $tailleurs = [
            [
                'nom' => 'Moussa Diallo',
                'email' => 'moussa.diallo@email.com',
                'telephone' => '+221 77 123 45 67',
                'adresse' => '123 Rue de la Couture, Dakar',
                'password' => Hash::make('password')
            ],
            [
                'nom' => 'Fatou Sall',
                'email' => 'fatou.sall@email.com',
                'telephone' => '+221 76 234 56 78',
                'adresse' => '456 Avenue des Artisans, Thiès',
                'password' => Hash::make('password')
            ],
            [
                'nom' => 'Ousmane Ba',
                'email' => 'ousmane.ba@email.com',
                'telephone' => '+221 75 345 67 89',
                'adresse' => '789 Boulevard du Style, Saint-Louis',
                'password' => Hash::make('password')
            ],
            

        ];

        foreach ($tailleurs as $tailleurData) {
            Tailleur::create($tailleurData);
        }

        // Créer des clients
        $clients = [
            [
                'nom' => 'Diop',
                'prenom' => 'Aissatou',
                'telephone' => '+221 77 111 22 33',
                'email' => 'aissatou.diop@email.com',
                'adresse' => '123 Rue des Fleurs, Dakar',
                'date_naissance' => '1985-03-15',
                'tailleur_id' => 1
            ],
            [
                'nom' => 'Ndiaye',
                'prenom' => 'Mamadou',
                'telephone' => '+221 76 222 33 44',
                'email' => 'mamadou.ndiaye@email.com',
                'adresse' => '456 Avenue de la Paix, Thiès',
                'date_naissance' => '1990-07-22',
                'tailleur_id' => 1
            ],
            [
                'nom' => 'Gueye',
                'prenom' => 'Fatou',
                'telephone' => '+221 75 333 44 55',
                'email' => 'fatou.gueye@email.com',
                'adresse' => '789 Boulevard de la Liberté, Saint-Louis',
                'date_naissance' => '1988-11-08',
                'tailleur_id' => 2
            ],
            [
                'nom' => 'Fall',
                'prenom' => 'Omar',
                'telephone' => '+221 77 444 55 66',
                'email' => 'omar.fall@email.com',
                'adresse' => '321 Rue du Commerce, Dakar',
                'date_naissance' => '1992-05-12',
                'tailleur_id' => 2
            ],
            [
                'nom' => 'Sy',
                'prenom' => 'Aminata',
                'telephone' => '+221 76 555 66 77',
                'email' => 'aminata.sy@email.com',
                'adresse' => '654 Avenue de la République, Thiès',
                'date_naissance' => '1987-09-30',
                'tailleur_id' => 3
            ]
        ];

        foreach ($clients as $clientData) {
            Client::create($clientData);
        }

        // Créer des mesures
        $mesures = [
            [
                'client_id' => 1,
                'tour_poitrine' => 95.5,
                'tour_taille' => 75.0,
                'tour_hanches' => 98.0,
                'longueur' => 165.0,
                'epaules' => 42.0,
                'date_mesure' => now()->subDays(30)
            ],
            [
                'client_id' => 1,
                'tour_poitrine' => 94.0,
                'tour_taille' => 74.0,
                'tour_hanches' => 97.0,
                'longueur' => 165.0,
                'epaules' => 42.0,
                'date_mesure' => now()->subDays(15)
            ],
            [
                'client_id' => 2,
                'tour_poitrine' => 110.0,
                'tour_taille' => 95.0,
                'tour_hanches' => 115.0,
                'longueur' => 175.0,
                'epaules' => 48.0,
                'date_mesure' => now()->subDays(20)
            ],
            [
                'client_id' => 3,
                'tour_poitrine' => 88.0,
                'tour_taille' => 68.0,
                'tour_hanches' => 92.0,
                'longueur' => 160.0,
                'epaules' => 38.0,
                'date_mesure' => now()->subDays(10)
            ],
            [
                'client_id' => 4,
                'tour_poitrine' => 105.0,
                'tour_taille' => 88.0,
                'tour_hanches' => 108.0,
                'longueur' => 180.0,
                'epaules' => 45.0,
                'date_mesure' => now()->subDays(25)
            ],
            [
                'client_id' => 5,
                'tour_poitrine' => 92.0,
                'tour_taille' => 72.0,
                'tour_hanches' => 96.0,
                'longueur' => 162.0,
                'epaules' => 40.0,
                'date_mesure' => now()->subDays(5)
            ]
        ];

        foreach ($mesures as $mesureData) {
            Mesure::create($mesureData);
        }

        // Créer des commandes
        $commandes = [
            [
                'client_id' => 1,
                'tailleur_id' => 1,
                'date_commande' => now()->subDays(30),
                'date_livraison' => now()->addDays(5),
                'statut' => 'en_cours',
                'montant' => 25000,
                'description' => 'Boubou traditionnel en wax'
            ],
            [
                'client_id' => 2,
                'tailleur_id' => 1,
                'date_commande' => now()->subDays(25),
                'date_livraison' => now()->addDays(2),
                'statut' => 'en_cours',
                'montant' => 35000,
                'description' => 'Costume 3 pièces pour mariage'
            ],
            [
                'client_id' => 3,
                'tailleur_id' => 2,
                'date_commande' => now()->subDays(20),
                'date_livraison' => now()->subDays(5),
                'statut' => 'terminee',
                'montant' => 18000,
                'description' => 'Robe de soirée élégante'
            ],
            [
                'client_id' => 4,
                'tailleur_id' => 2,
                'date_commande' => now()->subDays(15),
                'date_livraison' => now()->addDays(10),
                'statut' => 'en_cours',
                'montant' => 42000,
                'description' => 'Tenue complète cérémonie'
            ],
            [
                'client_id' => 5,
                'tailleur_id' => 3,
                'date_commande' => now()->subDays(10),
                'date_livraison' => now()->addDays(15),
                'statut' => 'en_cours',
                'montant' => 28000,
                'description' => 'Ensemble pantalon et chemise'
            ]
        ];

        foreach ($commandes as $commandeData) {
            Commande::create($commandeData);
        }

        // Créer des rappels
        $rappels = [
            [
                'commande_id' => 1,
                'date_rappel' => now()->addDays(3),
                'message' => 'Rappel: Livraison du boubou traditionnel dans 3 jours',
                'type' => 'email',
                'envoye' => false
            ],
            [
                'commande_id' => 2,
                'date_rappel' => now()->addDays(1),
                'message' => 'Rappel: Livraison du costume 3 pièces demain',
                'type' => 'sms',
                'envoye' => false
            ],
            [
                'commande_id' => 4,
                'date_rappel' => now()->addDays(8),
                'message' => 'Rappel: Livraison de la tenue cérémonie dans 8 jours',
                'type' => 'email',
                'envoye' => false
            ]
        ];

        foreach ($rappels as $rappelData) {
            Rappel::create($rappelData);
        }

        echo "✅ Base de données initialisée avec succès!\n";
        echo "👤 Admin: admin@miabtela.com / password\n";
        echo "👔 Tailleurs créés: 3\n";
        echo "👥 Clients créés: 5\n";
        echo "📏 Mesures créées: 6\n";
        echo "🛍️ Commandes créées: 5\n";
        echo "🔔 Rappels créés: 3\n";
    }
}
