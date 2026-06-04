<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStaffTable extends Migration
{
    public function up()
    {
        Schema::create('staff', function (Blueprint $table) {
            $table->id();
            $table->string('firstname');
            $table->string('lastname');
            $table->string('email')->unique();
            $table->string('p_address');
            $table->unsignedBigInteger('department_id');
            $table->string('c_address');
            $table->string('specification');
            $table->string('phone');
            $table->string('n_id');
            $table->date('date_of_birth');
            $table->string('blood_group');
            $table->boolean('gender');
            $table->boolean('status');
            $table->string('role');
            $table->string('image')->nullable();
            $table->string('document')->nullable();
            $table->text('bio')->nullable();
            $table->timestamps();

            $table->foreign('department_id')->references('id')->on('departments')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('staff');
    }
}
