<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rappel extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id',
        'date_rappel',
        'message',
        'type',
        'statut',
        'commande_id',
    ];

    protected $casts = [
        'date_rappel' => 'datetime',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }
    public function commande() {
        return $this->belongsTo(Commande::class);
    }
}
