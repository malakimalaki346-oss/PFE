<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('tarifs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('chambre_id')->constrained()->onDelete('cascade');
            $table->foreignId('saison_id')->constrained()->onDelete('cascade');
            $table->decimal('prix_nuit', 10, 2);
            $table->decimal('prix_personne', 10, 2)->default(0);
            $table->decimal('prix_enfant', 10, 2)->default(100);
            $table->timestamps();
            
            $table->unique(['chambre_id', 'saison_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('tarifs');
    }
};