<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateHospitalsSpecialitiesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return  void
     */
    public function up()
    {
        Schema::create('hospitals_specialities', function (Blueprint $table) {
            $table->increments('id');
            $table->timestamps();

                                                $table->integer('hospital_id')->length(9)
                                                ->nullable()
                        ;
                                                $table->integer('speciality_id')->length(9)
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
      
        Schema::dropIfExists('hospitals_specialities');
    }
}