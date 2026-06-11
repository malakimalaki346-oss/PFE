<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tarif extends Model
{
    use HasFactory;

    protected $fillable = [
        'chambre_id',
        'saison_id',
        'prix_nuit',
        'prix_personne',
        'prix_enfant',
    ];

    protected $casts = [
        'prix_nuit' => 'decimal:2',
        'prix_personne' => 'decimal:2',
        'prix_enfant' => 'decimal:2',
    ];

    public function chambre()
    {
        return $this->belongsTo(Chambre::class);
    }

    public function saison()
    {
        return $this->belongsTo(Saison::class);
    }

    public function calculerMontant($nbNuits, $nbAdultes, $nbEnfants, $nbBebes)
    {
        $total = $this->prix_nuit * $nbNuits;
        
        if ($nbAdultes > 2) {
            $adultesSupp = $nbAdultes - 2;
            $total += $this->prix_personne * $adultesSupp * $nbNuits;
        }
        
        if ($nbEnfants > 0) {
            $total += $this->prix_enfant * $nbEnfants * $nbNuits;
        }
        
        return $total;
    }
}