<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFichesSuiviTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
   public function up()
{
    Schema::create('fiches_suivi', function (Blueprint $table) {
        $table->id();
        $table->foreignId('materiel_id')->constrained('materiel_ajout')->onDelete('cascade');
        $table->string('designation');
        $table->integer('quantite');
        $table->enum('rechange', ['Oui', 'Non']);
        $table->decimal('montant', 12, 2)->nullable();
        $table->string('technicien');
        $table->date('date_intervention');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('fiches_suivi');
    }
}



