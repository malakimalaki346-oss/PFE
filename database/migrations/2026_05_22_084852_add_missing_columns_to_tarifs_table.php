<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('tarifs', function (Blueprint $table) {
            // Ajouter seulement les colonnes qui n'existent pas
            if (!Schema::hasColumn('tarifs', 'prix_enfant')) {
                $table->decimal('prix_enfant', 10, 2)->default(100)->after('prix_personne');
            }
            if (!Schema::hasColumn('tarifs', 'prix_personne_supp')) {
                $table->decimal('prix_personne_supp', 10, 2)->default(0)->after('prix_nuit');
            }
        });
    }

    public function down()
    {
        Schema::table('tarifs', function (Blueprint $table) {
            if (Schema::hasColumn('tarifs', 'prix_enfant')) {
                $table->dropColumn('prix_enfant');
            }
            if (Schema::hasColumn('tarifs', 'prix_personne_supp')) {
                $table->dropColumn('prix_personne_supp');
            }
        });
    }
};