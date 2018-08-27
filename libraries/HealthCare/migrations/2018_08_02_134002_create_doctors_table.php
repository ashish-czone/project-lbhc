<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateDoctorsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return  void
     */
    public function up()
    {
        Schema::create('doctors', function (Blueprint $table) {
            $table->increments('id');
            $table->timestamps();

                                                $table->string('title', 190)
                                    ;
            $table->string('slug', 190);
                                                $table->string('degree', 1000)
                                    ;
                                                $table->text('description')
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
      
        Schema::dropIfExists('doctors');
    }
}