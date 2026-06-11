<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('reservations', function (Blueprint $table) {
            // Ajouter les colonnes client si elles n'existent pas
            if (!Schema::hasColumn('reservations', 'nom_client')) {
                $table->string('nom_client')->nullable()->after('chambre_id');
            }
            if (!Schema::hasColumn('reservations', 'email_client')) {
                $table->string('email_client')->nullable()->after('nom_client');
            }
            if (!Schema::hasColumn('reservations', 'telephone_client')) {
                $table->string('telephone_client')->nullable()->after('email_client');
            }
            if (!Schema::hasColumn('reservations', 'nb_enfants')) {
                $table->integer('nb_enfants')->default(0)->after('nb_personnes');
            }
            if (!Schema::hasColumn('reservations', 'nb_bebes')) {
                $table->integer('nb_bebes')->default(0)->after('nb_enfants');
            }
            if (!Schema::hasColumn('reservations', 'notes')) {
                $table->text('notes')->nullable()->after('statut');
            }
        });
    }

    public function down()
    {
        Schema::table('reservations', function (Blueprint $table) {
            $columns = ['nom_client', 'email_client', 'telephone_client', 'nb_enfants', 'nb_bebes', 'notes'];
            foreach ($columns as $column) {
                if (Schema::hasColumn('reservations', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};