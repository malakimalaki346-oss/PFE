<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Parametre extends Model
{
    protected $fillable = ['cle', 'valeur', 'type', 'groupe'];

    protected $casts = [
        'valeur' => 'string',
    ];

    /**
     * Recuperer la valeur d'un parametre
     */
    public static function get(string $cle, $default = null)
    {
        $param = Cache::remember('param_' . $cle, 3600, function () use ($cle) {
            return self::where('cle', $cle)->first();
        });

        return $param ? $param->valeur : $default;
    }

    /**
     * Definir un parametre
     */
    public static function set(string $cle, $valeur = null, string $type = 'text', string $groupe = 'general')
    {
        $result = self::updateOrCreate(
            ['cle' => $cle],
            ['valeur' => $valeur, 'type' => $type, 'groupe' => $groupe]
        );

        // Effacer le cache
        Cache::forget('param_' . $cle);

        return $result;
    }

    /**
     * Vider tout le cache des parametres
     */
    public static function clearCache()
    {
        $all = self::all();
        foreach ($all as $param) {
            Cache::forget('param_' . $param->cle);
        }
    }
}
