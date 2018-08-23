<?php

Route::group(['prefix' => ''], function (){

    Route::get('/find-a-doctor', ['uses' => \Czone\HealthCare\Controllers\Admin\DoctorsAdminController::class.'@index']);

});