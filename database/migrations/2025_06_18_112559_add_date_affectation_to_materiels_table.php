<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDateAffectationToMaterielsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
         Schema::table('materiels', function (Blueprint $table) {
        $table->date('date_affectation')->nullable()->after('employe_id');
    });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
       Schema::table('materiels', function (Blueprint $table) {
        $table->dropColumn('date_affectation');
    });
    }
}





