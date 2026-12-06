<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Saison;
use App\Models\Chambre;
use App\Models\Tarif;
use Carbon\Carbon;

class SaisonTarifSeeder extends Seeder
{
    public function run()
    {
        // Vider les tables existantes
        Tarif::truncate();
        Saison::truncate();
        
        // Creation des saisons avec periodes specifiques
        $saisons = [
            [
                'nom' => 'Haute Saison',
                'date_debut' => Carbon::create(2026, 7, 1),
                'date_fin' => Carbon::create(2026, 8, 31),
            ],
            [
                'nom' => 'Basse Saison',
                'date_debut' => Carbon::create(2026, 1, 1),
                'date_fin' => Carbon::create(2026, 4, 30),
            ],
            [
                'nom' => 'Printemps',
                'date_debut' => Carbon::create(2026, 5, 1),
                'date_fin' => Carbon::create(2026, 6, 30),
            ],
            [
                'nom' => 'Hiver',
                'date_debut' => Carbon::create(2026, 12, 1),
                'date_fin' => Carbon::create(2026, 12, 20),
            ],
            [
                'nom' => 'Vacances de Noël',
                'date_debut' => Carbon::create(2026, 12, 21),
                'date_fin' => Carbon::create(2026, 12, 31),
            ],
        ];
        
        foreach ($saisons as $saisonData) {
            Saison::create($saisonData);
        }
        
        // Association des tarifs par chambre et par saison
        $chambres = Chambre::all();
        $saisonsList = Saison::all();
        
        $tarifsConfig = [
            'Chambre Standard' => [
                'Haute Saison' => ['prix_nuit' => 800, 'prix_personne' => 150],
                'Basse Saison' => ['prix_nuit' => 500, 'prix_personne' => 100],
                'Printemps' => ['prix_nuit' => 650, 'prix_personne' => 120],
                'Hiver' => ['prix_nuit' => 450, 'prix_personne' => 90],
                'Vacances de Noel' => ['prix_nuit' => 900, 'prix_personne' => 180],
            ],
            'Chambre Deluxe' => [
                'Haute Saison' => ['prix_nuit' => 1200, 'prix_personne' => 200],
                'Basse Saison' => ['prix_nuit' => 850, 'prix_personne' => 150],
                'Printemps' => ['prix_nuit' => 1000, 'prix_personne' => 180],
                'Hiver' => ['prix_nuit' => 750, 'prix_personne' => 130],
                'Vacances de Noel' => ['prix_nuit' => 1400, 'prix_personne' => 250],
            ],
            'Suite Royale' => [
                'Haute Saison' => ['prix_nuit' => 2500, 'prix_personne' => 350],
                'Basse Saison' => ['prix_nuit' => 1800, 'prix_personne' => 250],
                'Printemps' => ['prix_nuit' => 2100, 'prix_personne' => 300],
                'Hiver' => ['prix_nuit' => 1600, 'prix_personne' => 220],
                'Vacances de Noel' => ['prix_nuit' => 3000, 'prix_personne' => 400],
            ],
            'Chambre Familiale' => [
                'Haute Saison' => ['prix_nuit' => 1500, 'prix_personne' => 180],
                'Basse Saison' => ['prix_nuit' => 1100, 'prix_personne' => 130],
                'Printemps' => ['prix_nuit' => 1300, 'prix_personne' => 150],
                'Hiver' => ['prix_nuit' => 1000, 'prix_personne' => 120],
                'Vacances de Noel' => ['prix_nuit' => 1700, 'prix_personne' => 200],
            ],
            'Chambre Patio' => [
                'Haute Saison' => ['prix_nuit' => 700, 'prix_personne' => 120],
                'Basse Saison' => ['prix_nuit' => 480, 'prix_personne' => 80],
                'Printemps' => ['prix_nuit' => 600, 'prix_personne' => 100],
                'Hiver' => ['prix_nuit' => 420, 'prix_personne' => 70],
                'Vacances de Noel' => ['prix_nuit' => 850, 'prix_personne' => 150],
            ],
            'Suite Princiere' => [
                'Haute Saison' => ['prix_nuit' => 3500, 'prix_personne' => 500],
                'Basse Saison' => ['prix_nuit' => 2800, 'prix_personne' => 400],
                'Printemps' => ['prix_nuit' => 3100, 'prix_personne' => 450],
                'Hiver' => ['prix_nuit' => 2500, 'prix_personne' => 350],
                'Vacances de Noel' => ['prix_nuit' => 4000, 'prix_personne' => 600],
            ],
        ];
        
        $prixEnfant = 100;
        
        foreach ($chambres as $chambre) {
            $chambreNom = $chambre->nom;
            if (isset($tarifsConfig[$chambreNom])) {
                foreach ($saisonsList as $saison) {
                    if (isset($tarifsConfig[$chambreNom][$saison->nom])) {
                        $config = $tarifsConfig[$chambreNom][$saison->nom];
                        Tarif::create([
                            'chambre_id' => $chambre->id,
                            'saison_id' => $saison->id,
                            'prix_nuit' => $config['prix_nuit'],
                            'prix_personne' => $config['prix_personne'],
                            'prix_enfant' => $prixEnfant,
                        ]);
                    }
                }
            }
        }
    }
}