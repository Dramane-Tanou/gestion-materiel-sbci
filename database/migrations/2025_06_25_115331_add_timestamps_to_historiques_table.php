<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTimestampsToHistoriquesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('historiques', function (Blueprint $table) {
            if (!Schema::hasColumn('historiques', 'created_at') && !Schema::hasColumn('historiques', 'updated_at')) {
                $table->timestamps(); // Ajoute created_at et updated_at uniquement si elles n'existent pas
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('historiques', function (Blueprint $table) {
            if (Schema::hasColumn('historiques', 'created_at') && Schema::hasColumn('historiques', 'updated_at')) {
                $table->dropTimestamps(); // Supprime si elles existent
            }
        });
    }
}
