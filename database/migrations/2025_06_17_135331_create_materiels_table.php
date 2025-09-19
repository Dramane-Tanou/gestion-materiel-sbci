<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMaterielsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('materiels', function (Blueprint $table) {
    $table->id();
    $table->string('nom');
    $table->string('type');
     $table->string('numero_serie')->unique();
    $table->unsignedBigInteger('materiel_ajout_id')->nullable(); // supp apres si ça fonctionne pas 
    $table->foreign('materiel_ajout_id')->references('id')->on('materiel_ajout');//supp apres si ça fonctionne pas 
  
    $table->unsignedBigInteger('employe_id')->nullable(); // à qui est affecté
    $table->timestamps();

    $table->foreign('employe_id')->references('id')->on('employes')->onDelete('set null');
});

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('materiels');
    }
}
