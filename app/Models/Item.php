<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $fillable = ['commande_id', 'nom', 'quantite', 'prix'];

    // Relation vers la commande
    public function commande()
    {
        return $this->belongsTo(Commande::class);
    }
}
