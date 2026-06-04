<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDoctorsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('doctors', function (Blueprint $table) {
            $table->id();
            $table->string('firstname');
            $table->string('lastname');
            $table->string('email')->unique();
            $table->string('p_address');
            $table->string('c_address');
            $table->string('department_id');
            $table->string('specification');
            $table->integer('phone')->unique();
            $table->integer('n_id')->unique();
            $table->longText('bio');
            $table->string('date_of_birth');
            $table->tinyInteger('blood_group');
            $table->tinyInteger('gender');
            $table->tinyInteger('status');
            $table->softDeletes();
            $table->string('image')->nullable();
            $table->string('document')->nullable();
            /*$table->foreign('department_id')->references('id')->on('departments')->onDelete('cascade')->onUpdate('cascade');*/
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
        Schema::dropIfExists('doctors');
    }
}
