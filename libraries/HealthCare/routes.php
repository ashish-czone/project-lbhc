<?php

Route::group(['prefix' => '', 'middleware' => ['web', \Igaster\LaravelTheme\Middleware\setTheme::class.':bs3']], function (){

    Route::get('/find-a-doctor', ['uses' => \Czone\HealthCare\Controllers\DoctorsController::class.'@searchDoctors']);

});