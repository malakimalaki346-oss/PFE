<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('reservations', function (Blueprint $table) {
            $table->integer('nb_enfants')->default(0)->after('nb_personnes');
            $table->integer('nb_bebes')->default(0)->after('nb_enfants');
            $table->string('nom_client')->nullable()->after('user_id');
            $table->string('email_client')->nullable()->after('nom_client');
            $table->string('telephone_client')->nullable()->after('email_client');
            $table->foreignId('user_id')->nullable()->change();
        });
    }

    public function down()
    {
        Schema::table('reservations', function (Blueprint $table) {
            $table->dropColumn(['nb_enfants', 'nb_bebes', 'nom_client', 'email_client', 'telephone_client']);
            $table->foreignId('user_id')->nullable(false)->change();
        });
    }
};
