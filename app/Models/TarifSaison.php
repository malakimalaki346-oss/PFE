<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TarifSaison extends Model
{
    protected $fillable = [
        'chambre_id',
        'saison_id',
        'prix_nuit',
        'prix_personne_supp',
        'prix_enfant'
    ];

    protected $casts = [
        'prix_nuit' => 'decimal:2',
        'prix_personne_supp' => 'decimal:2',
        'prix_enfant' => 'decimal:2'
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
        
        // Supplement pour adultes supplementaires (au-dela de 2)
        if ($nbAdultes > 2) {
            $adultesSupp = $nbAdultes - 2;
            $total += $this->prix_personne_supp * $adultesSupp * $nbNuits;
        }
        
        // Supplement pour enfants
        if ($nbEnfants > 0) {
            $total += $this->prix_enfant * $nbEnfants * $nbNuits;
        }
        
        return $total;
    }
}