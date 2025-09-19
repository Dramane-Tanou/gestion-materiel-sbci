<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEmployesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
   public function up()
{
    Schema::create('employes', function (Blueprint $table) {
        $table->id();
        $table->string('nom_complet',191);
        $table->string('poste',191)->nullable();
        $table->string('departement',191)->nullable();
        $table->string('telephone',20)->nullable();
        $table->string('email',191)->unique()->nullable();
        $table->string('matricule',50)->nullable();
        $table->date('date_embauche')->nullable();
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
        Schema::dropIfExists('employes');
    }
   
}
