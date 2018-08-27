<?php

Route::group(['prefix' => '', 'middleware' => ['web', \Igaster\LaravelTheme\Middleware\setTheme::class.':bs3']], function (){

    Route::get('/specialities', ['uses' => \Czone\HealthCare\Controllers\SpecialitiesController::class.'@index']);
    Route::get('/specialities/{slug}', ['as' => 'speciality.detail', 'uses' => \Czone\HealthCare\Controllers\SpecialitiesController::class.'@detail']);

    Route::get('/hospitals/{slug?}', ['as' => 'hospitals.index', 'uses' => \Czone\HealthCare\Controllers\HospitalsController::class.'@index']);

    Route::get('/find-a-doctor', ['uses' => \Czone\HealthCare\Controllers\DoctorsController::class.'@index']);
    Route::get('/doctor/{slug}', ['as' => 'doctor.profile', 'uses' => \Czone\HealthCare\Controllers\DoctorsController::class.'@profile']);

});