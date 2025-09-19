<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMaterielAjoutTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */

    public function up(): void
{
    Schema::create('materiel_ajout', function (Blueprint $table) {
        $table->id();
        $table->string('nom');
        $table->string('type');
        $table->string('numero_serie')->unique();
        $table->date('date_ajout');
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
        Schema::dropIfExists('materiel_ajout');
    }
}
