<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateHospitalIncomesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('hospital_incomes', function (Blueprint $table) {
            $table->id();
            $table->decimal('total_income', 15, 2)->default(0);
            $table->timestamps();
        });

        // Insert initial income row
        DB::table('hospital_incomes')->insert(['total_income' => 0]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('hospital_incomes');
    }
}
