<?php

// database/migrations/xxxx_xx_xx_xxxxxx_add_salary_and_bonus_to_doctors_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSalaryAndBonusToDoctorsTable extends Migration
{
    public function up()
    {
        Schema::table('doctors', function (Blueprint $table) {
            $table->decimal('monthly_salary', 10, 2)->default(0);
            $table->decimal('bonus', 10, 2)->default(0);
        });
    }

    public function down()
    {
        Schema::table('doctors', function (Blueprint $table) {
            $table->dropColumn('monthly_salary');
            $table->dropColumn('bonus');
        });
    }
}
