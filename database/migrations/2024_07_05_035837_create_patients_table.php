<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePatientsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('patients', function (Blueprint $table) {

            $table->id();
            $table->string('mr_mrs');
            $table->string('name');
            $table->integer('age');
            $table->string('gender');
            $table->unsignedBigInteger('doctor_id');
            $table->integer('turn_number')->unique();
            $table->decimal('fees', 8, 2)->after('turn_number');

            $table->timestamps();

            $table->foreign('doctor_id')->references('id')->on('doctors')->onDelete('cascade');
        });
    }

    public function down()
    {

        Schema::table('patients', function (Blueprint $table) {
            $table->dropColumn('fees');
        });;

    }
}
