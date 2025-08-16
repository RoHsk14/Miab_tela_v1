<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Client;
use Illuminate\Support\Str;

class CommandeFactory extends Factory
{
    protected $model = \App\Models\Commande::class;

    public function definition()
    {
        return [
            'client_id' => Client::factory(), // crée un client si besoin
            'description' => $this->faker->sentence(4),
            'montant' => $this->faker->numberBetween(10000, 100000),
            'statut' => $this->faker->randomElement(['en_cours', 'terminee', 'annulee']),
            'date_commande' => $this->faker->dateTimeBetween('-1 years', 'now'),
            'date_livraison' => $this->faker->dateTimeBetween('now', '+1 months'),
        ];
    }
}
