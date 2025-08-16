<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Commande;

class ItemFactory extends Factory
{
    protected $model = \App\Models\Item::class;

    public function definition()
    {
        return [
            'commande_id' => Commande::factory(), // crée une commande si besoin
            'nom' => $this->faker->word(),
            'quantite' => $this->faker->numberBetween(1, 10),
            'prix_unitaire' => $this->faker->numberBetween(1000, 50000),
        ];
    }
}
