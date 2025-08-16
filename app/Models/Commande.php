<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Commande extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id',
        'tailleur_id',
        'date_commande',
        'date_livraison',
        'statut',
        'montant',
        'description',
    ];

    protected $casts = [
        'date_commande' => 'datetime',
        'date_livraison' => 'datetime',
        'montant' => 'decimal:2',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class, 'client_id', 'id');
    }
    public function tailleur()
    {
        return $this->belongsTo(Tailleur::class);
    }

    public function rappels()
    {
        return $this->hasMany(Rappel::class);
    }

     // Si chaque commande a plusieurs items
     public function items()
     {
         return $this->hasMany(Item::class); // Remplace "Item" par le nom de ton modèle d'items
     }
}
