<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('reservations', function (Blueprint $table) {
            if (!Schema::hasColumn('reservations', 'nom_client')) {
                $table->string('nom_client')->nullable()->after('user_id');
            }
            if (!Schema::hasColumn('reservations', 'email_client')) {
                $table->string('email_client')->nullable()->after('nom_client');
            }
            if (!Schema::hasColumn('reservations', 'telephone_client')) {
                $table->string('telephone_client')->nullable()->after('email_client');
            }
        });
    }

    public function down()
    {
        Schema::table('reservations', function (Blueprint $table) {
            $table->dropColumn(['nom_client', 'email_client', 'telephone_client']);
        });
    }
};