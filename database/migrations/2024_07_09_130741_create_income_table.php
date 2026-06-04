<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateIncomeTable extends Migration
{
    public function up()
    {
        Schema::create('income', function (Blueprint $table) {
            $table->id();
            $table->decimal('amount', 10, 2);
            $table->string('source')->nullable();
            $table->date('received_at');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('income');
    }
}
