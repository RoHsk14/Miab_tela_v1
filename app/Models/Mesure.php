<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mesure extends Model
{

    protected $fillable = [
        'client_id',
        'type',
        'tour_poitrine',
        'tour_taille',
        'tour_hanches',
        'epaules',
        'longueur',
        'tour_bras',
        'longueur_pantalon',
        'tour_cuisse',
        'tour_genou',
        'tour_cheville',
        'notes',
    ];

    protected $casts = [
        'tour_poitrine' => 'decimal:2',
        'tour_taille' => 'decimal:2',
        'tour_hanches' => 'decimal:2',
        'longueur_epaule' => 'decimal:2',
        'longueur_bras' => 'decimal:2',
        'tour_bras' => 'decimal:2',
        'longueur_pantalon' => 'decimal:2',
        'tour_cuisse' => 'decimal:2',
        'tour_genou' => 'decimal:2',
        'tour_cheville' => 'decimal:2',
        'date_mesure' => 'datetime',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }
}
