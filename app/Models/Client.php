<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    protected $fillable = [
        'nom', 
        'prenom', 
        'telephone', 
        'email',
        'adresse',
        'date_naissance',
        'tailleur_id'
    ];

    protected $casts = [
        'date_naissance' => 'date', // ou 'datetime' si elle contient aussi l'heure
    ];

    public function tailleur()
    {
        return $this->belongsTo(Tailleur::class);
    }

    public function mesures()
    {
        return $this->hasMany(Mesure::class);
    }

    public function commandes()
    {
        return $this->hasMany(Commande::class, 'client_id', 'id');
    }
    

    public function rappels() {
        return $this->hasMany(Rappel::class);
    }
}
