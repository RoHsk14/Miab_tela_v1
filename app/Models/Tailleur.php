<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Tailleur extends Model
{
    use HasFactory; 

    protected $fillable = [
        'nom',
        'email',
        'telephone',
        'adresse',
        'password',
        // autres champs spécifiques
    ];

    // Relations
    public function clients()
    {
        return $this->hasMany(Client::class);
    }
}
