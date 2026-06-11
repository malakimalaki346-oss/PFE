<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Photo extends Model
{
    use HasFactory;

    protected $fillable = [
        'chambre_id',
        'chemin',
        'ordre',
    ];

    /**
     * Relation : une photo appartient à une chambre
     */
    public function chambre()
    {
        return $this->belongsTo(Chambre::class);
    }

    /**
     * Accessor : retourne l'URL publique de la photo
     */
    public function getUrlAttribute(): string
    {
        return Storage::url($this->chemin);
    }

    /**
     * Supprime le fichier physique du stockage
     */
    public function supprimerFichier(): bool
    {
        return Storage::disk('public')->delete($this->chemin);
    }
}
