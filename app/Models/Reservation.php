<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Reservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'chambre_id',
        'nom_client',
        'email_client',
        'telephone_client',
        'date_arrivee',
        'date_depart',
        'nb_personnes',
        'nb_enfants',
        'nb_bebes',
        'montant_total',
        'statut',
        'notes',
    ];

    protected $casts = [
        'date_arrivee'  => 'date',
        'date_depart'   => 'date',
        'montant_total' => 'decimal:2',
    ];

    // Statuts possibles
    const STATUT_EN_ATTENTE = 'en_attente';
    const STATUT_CONFIRMEE  = 'confirmee';
    const STATUT_ANNULEE    = 'annulee';
    const STATUT_TERMINEE   = 'terminee';

    /**
     * Relation : une réservation appartient à un utilisateur
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relation : une réservation appartient à une chambre
     */
    public function chambre()
    {
        return $this->belongsTo(Chambre::class);
    }

    /**
     * Accessor : nombre de nuits du séjour
     */
    public function getNbNuitsAttribute(): int
    {
        return $this->date_arrivee->diffInDays($this->date_depart);
    }

    /**
     * Accessor : nombre total de personnes (adultes + enfants)
     */
    public function getTotalPersonnesAttribute(): int
    {
        return ($this->nb_personnes ?? 0) + ($this->nb_enfants ?? 0);
    }

    /**
     * Accessor : libellé coloré du statut
     */
    public function getStatutBadgeAttribute(): array
    {
        return match ($this->statut) {
            self::STATUT_EN_ATTENTE => ['label' => 'En attente',  'class' => 'bg-yellow-100 text-yellow-800'],
            self::STATUT_CONFIRMEE  => ['label' => 'Confirmée',   'class' => 'bg-green-100 text-green-800'],
            self::STATUT_ANNULEE    => ['label' => 'Annulée',     'class' => 'bg-red-100 text-red-800'],
            self::STATUT_TERMINEE   => ['label' => 'Terminée',    'class' => 'bg-gray-100 text-gray-600'],
            default                 => ['label' => $this->statut, 'class' => 'bg-gray-100 text-gray-600'],
        };
    }

    /**
     * Vérifie si la réservation peut être annulée par le client
     */
    public function peutEtreAnnulee(): bool
    {
        return $this->statut === self::STATUT_EN_ATTENTE
            && $this->date_arrivee->isFuture();
    }

    /**
     * Scope : réservations actives (en attente ou confirmées)
     */
    public function scopeActives(Builder $query): Builder
    {
        return $query->whereIn('statut', [self::STATUT_EN_ATTENTE, self::STATUT_CONFIRMEE]);
    }
}
