<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Parametre;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Cache;

class AdminParametreController extends Controller
{
    public function index()
    {
        $parametres = Parametre::all()->groupBy('groupe');
        return view('admin.parametres.index', compact('parametres'));
    }

    public function update(Request $request)
    {
        // 1. Sauvegarder les textes (y compris les numéros de téléphone)
        if ($request->has('textes')) {
            foreach ($request->textes as $key => $value) {
                Parametre::updateOrCreate(
                    ['cle' => $key],
                    ['valeur' => $value, 'type' => 'text', 'groupe' => 'general']
                );
                // Effacer le cache pour cette clé
                Cache::forget('param_' . $key);
            }
        }

        // 2. Sauvegarder les images
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $key => $file) {
                if ($file && $file->isValid()) {
                    // Supprimer l'ancienne image
                    $old = Parametre::where('cle', $key)->first();
                    if ($old && $old->valeur && Storage::disk('public')->exists($old->valeur)) {
                        Storage::disk('public')->delete($old->valeur);
                    }

                    // Sauvegarder la nouvelle image
                    $path = $file->store('parametres', 'public');
                    Parametre::updateOrCreate(
                        ['cle' => $key],
                        ['valeur' => $path, 'type' => 'image', 'groupe' => 'general']
                    );
                    // Effacer le cache pour cette clé
                    Cache::forget('param_' . $key);
                }
            }
        }

        // 3. Sauvegarder les réseaux sociaux (champs individuels)
        $socialFields = ['social_facebook', 'social_instagram', 'social_twitter', 'social_linkedin'];
        foreach ($socialFields as $field) {
            if ($request->has($field)) {
                Parametre::updateOrCreate(
                    ['cle' => $field],
                    ['valeur' => $request->input($field), 'type' => 'text', 'groupe' => 'social']
                );
                Cache::forget('param_' . $field);
            }
        }

        return redirect()->back()->with('success', 'Parametres mis a jour avec succes !');
    }
}
