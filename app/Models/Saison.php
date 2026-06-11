<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Saison extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'date_debut',
        'date_fin',
    ];

    protected $casts = [
        'date_debut' => 'date',
        'date_fin'   => 'date',
    ];

    /**
     * Relation : une saison a plusieurs tarifs
     */
    public function tarifs()
    {
        return $this->hasMany(Tarif::class);
    }

    /**
     * Retourne la saison active aujourd'hui (statique)
     */
    public static function active(): ?self
    {
        $today = Carbon::today();
        return static::where('date_debut', '<=', $today)
            ->where('date_fin', '>=', $today)
            ->first();
    }

    /**
     * Retourne la saison active pour une date donnée
     */
    public static function pourDate($date): ?self
    {
        return static::where('date_debut', '<=', $date)
            ->where('date_fin', '>=', $date)
            ->first();
    }

    /**
     * Vérifie si la saison est actuellement active
     */
    public function isActive(): bool
    {
        $today = Carbon::today();
        return $today->between($this->date_debut, $this->date_fin);
    }
}
