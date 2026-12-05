<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('tarifs', function (Blueprint $table) {
            if (!Schema::hasColumn('tarifs', 'prix_enfant')) {
                $table->decimal('prix_enfant', 8, 2)->nullable()->after('prix_personne');
            }
            if (!Schema::hasColumn('tarifs', 'prix_bebe')) {
                $table->decimal('prix_bebe', 8, 2)->default(0)->after('prix_enfant');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tarifs', function (Blueprint $table) {
            if (Schema::hasColumn('tarifs', 'prix_enfant')) {
                $table->dropColumn('prix_enfant');
            }
            if (Schema::hasColumn('tarifs', 'prix_bebe')) {
                $table->dropColumn('prix_bebe');
            }
        });
    }
};
