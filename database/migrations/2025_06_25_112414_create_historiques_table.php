<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('historiques', function (Blueprint $table) {
            $table->id();
            $table->string('action'); // Ajout, Modification, Suppression, Affectation, etc.
            $table->string('materiel_nom');
            $table->string('materiel_type')->nullable();
            $table->string('employe_nom')->nullable();
            $table->string('utilisateur')->nullable(); // email ou nom du user
            $table->timestamp('date_action')->useCurrent();
              $table->timestamps(); 
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('historiques');
    }
};
