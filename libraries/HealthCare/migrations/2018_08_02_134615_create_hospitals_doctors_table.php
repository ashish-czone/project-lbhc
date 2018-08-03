<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateHospitalsDoctorsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return  void
     */
    public function up()
    {
        Schema::create('hospitals_doctors', function (Blueprint $table) {
            $table->increments('id');
            $table->timestamps();

                                                $table->integer('doctor_id')->length(9)
                                                ->nullable()
                        ;
                                                $table->integer('hospital_id')->length(9)
                                                ->nullable()
                        ;
        

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return  void
     */
    public function down()
    {
      
        Schema::dropIfExists('hospitals_doctors');
    }
}