<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('details_tb', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('sid');
            $table->foreign('sid')->references('id')->on('student_tb');
            $table->string('english');
            $table->string('maths');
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
        Schema::dropIfExists('details_tb');
    }
};
