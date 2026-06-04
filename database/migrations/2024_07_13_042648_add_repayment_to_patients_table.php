<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRepaymentToPatientsTable extends Migration
{
    public function up()
    {
        Schema::table('patients', function (Blueprint $table) {
            $table->boolean('is_repaid')->default(false);
            $table->decimal('repaid_amount', 8, 2)->default(0);
        });
    }

    public function down()
    {
        Schema::table('patients', function (Blueprint $table) {
            $table->dropColumn('is_repaid');
            $table->dropColumn('repaid_amount');
        });
    }
}
