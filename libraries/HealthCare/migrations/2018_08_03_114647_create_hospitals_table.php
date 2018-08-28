<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateHospitalsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return  void
     */
    public function up()
    {
        Schema::create('hospitals', function (Blueprint $table) {
            $table->increments('id');
            $table->timestamps();

                                                $table->string('title', 190)
                                    ;
            $table->string('slug', 190);
                                                $table->text('address')
                                    ;
                                                $table->text('description')
                                    ;
            $table->text('short_description')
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
      
        Schema::dropIfExists('hospitals');
    }
}