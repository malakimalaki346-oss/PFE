<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Chambre extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'description',
        'nb_personnes_min',
        'nb_personnes_max',
    ];

    /**
     * Relation : une chambre a plusieurs photos (triees par ordre)
     * CORRIGE: utilise Photo::class au lieu de PhotoChambre::class
     */
    public function photos()
    {
        return $this->hasMany(Photo::class)->orderBy('ordre');
    }

    /**
     * Relation : une chambre a plusieurs tarifs (par saison)
     */
    public function tarifs()
    {
        return $this->hasMany(Tarif::class);
    }

    /**
     * Relation : une chambre a plusieurs reservations
     */
    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }

    /**
     * Retourne le tarif applicable pour une date donnee
     * en cherchant la saison correspondante
     */
    public function getTarifPourDate($date)
    {
        $date = Carbon::parse($date);

        // Chercher la saison qui correspond a la date
        $saison = Saison::where('date_debut', '<=', $date)
            ->where('date_fin', '>=', $date)
            ->first();

        if ($saison) {
            $tarif = $this->tarifs()->where('saison_id', $saison->id)->first();
            if ($tarif) {
                return $tarif;
            }
        }

        // Tarif par defaut (premier tarif disponible)
        return $this->tarifs()->first();
    }

    /**
     * Verifie si la chambre est disponible entre deux dates
     */
    public function isDisponible($dateArrivee, $dateDepart): bool
    {
        $dateArrivee = Carbon::parse($dateArrivee);
        $dateDepart = Carbon::parse($dateDepart);

        return !$this->reservations()
            ->whereIn('statut', ['en_attente', 'confirmee'])
            ->where(function ($query) use ($dateArrivee, $dateDepart) {
                $query->where(function ($q) use ($dateArrivee, $dateDepart) {
                    $q->where('date_arrivee', '<', $dateDepart)
                        ->where('date_depart', '>', $dateArrivee);
                });
            })->exists();
    }

    /**
     * Retourne la premiere photo (principale) ou null
     */
    public function getPhotoPrincipaleAttribute()
    {
        return $this->photos()->first();
    }

    /**
     * Accesseur : retourne le prix minimum pour cette chambre
     */
    public function getPrixMinAttribute()
    {
        $minPrix = $this->tarifs()->min('prix_nuit');
        return $minPrix ? number_format($minPrix, 2) : '0.00';
    }

    /**
     * Verifie si la chambre est disponible pour une periode donnee
     */
    public function getReservationsOverlap($dateArrivee, $dateDepart)
    {
        $dateArrivee = Carbon::parse($dateArrivee);
        $dateDepart = Carbon::parse($dateDepart);

        return $this->reservations()
            ->whereIn('statut', ['en_attente', 'confirmee'])
            ->where(function ($query) use ($dateArrivee, $dateDepart) {
                $query->whereBetween('date_arrivee', [$dateArrivee, $dateDepart->subDay()])
                    ->orWhereBetween('date_depart', [$dateArrivee->addDay(), $dateDepart])
                    ->orWhere(function ($q) use ($dateArrivee, $dateDepart) {
                        $q->where('date_arrivee', '<=', $dateArrivee)
                            ->where('date_depart', '>=', $dateDepart);
                    });
            })
            ->get();
    }
}