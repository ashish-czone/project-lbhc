<?php

namespace Czone\HealthCare;
use Illuminate\Support\ServiceProvider;
use Illuminate\Database\Eloquent\Relations\Relation;
use Czone\Core\Authorization\Classes\Permissions;
use Czone\Theme\Menus\Menus;
use Czone\Core\Api\Auth\CustomEloquentUserProvider;

class HealthCareServiceProvider extends ServiceProvider
{

        public function register()
        {

                                                                                                                                                    
        }


        public function boot()
        {

        
            \Gate::policy(\Czone\HealthCare\Models\HospitalsDoctor::class, \Czone\HealthCare\Policies\HospitalsDoctorPolicy::class);

        
            \Gate::policy(\Czone\HealthCare\Models\HospitalsSpeciality::class, \Czone\HealthCare\Policies\HospitalsSpecialityPolicy::class);

        
            \Gate::policy(\Czone\HealthCare\Models\Hospital::class, \Czone\HealthCare\Policies\HospitalPolicy::class);

        
            \Gate::policy(\Czone\HealthCare\Models\DoctorsSpeciality::class, \Czone\HealthCare\Policies\DoctorsSpecialityPolicy::class);

        
            \Gate::policy(\Czone\HealthCare\Models\HospitalsDoctor::class, \Czone\HealthCare\Policies\HospitalsDoctorPolicy::class);

        
            \Gate::policy(\Czone\HealthCare\Models\Doctor::class, \Czone\HealthCare\Policies\DoctorPolicy::class);

        
            \Gate::policy(\Czone\HealthCare\Models\Speciality::class, \Czone\HealthCare\Policies\SpecialityPolicy::class);

        
            $this->mergeConfigFrom(
                __DIR__.'/config/HealthCare.php', 'HealthCare'
            );
            $this->loadRoutesFrom(__DIR__.'/routes.php');
            $this->loadViewsFrom(__DIR__.'/views', 'HealthCare');
            $this->loadMigrationsFrom(__DIR__.'/migrations');


            Relation::morphMap([

                            \Czone\HealthCare\Models\HospitalsDoctor::class,
                            \Czone\HealthCare\Models\HospitalsSpeciality::class,
                            \Czone\HealthCare\Models\Hospital::class,
                            \Czone\HealthCare\Models\DoctorsSpeciality::class,
                            \Czone\HealthCare\Models\HospitalsDoctor::class,
                            \Czone\HealthCare\Models\Doctor::class,
                            \Czone\HealthCare\Models\Speciality::class,
            
            ]);

            Permissions::register('HealthCare',  HealthCareConstants::getPermissions());


            Menus::register(function (Menus $menus){
                $menus->set('HealthCare', [
                    'title' =>  'HealthCare',
                    'priority' => 10,
                    'icon' => 'fa-th-list',
                    'children' => [

                                            [
                                'title' =>  'hospitals_doctors',
                                'url'   =>  url('/admin/HealthCare/hospitals_doctors/index'),
                                'matches' =>  'admin/HealthCare/hospitals_doctors/*',
                                'priority' => 1,
                                'permission' => \Auth::user()->can( 'accessRule', [
                                        \Czone\HealthCare\Models\HospitalsDoctor::class,
                                        HealthCareConstants::PERM_HOSPITALS_DOCTORS_VIEW
                                    ] )
                            ],

                                            [
                                'title' =>  'hospitals_specialities',
                                'url'   =>  url('/admin/HealthCare/hospitals_specialities/index'),
                                'matches' =>  'admin/HealthCare/hospitals_specialities/*',
                                'priority' => 1,
                                'permission' => \Auth::user()->can( 'accessRule', [
                                        \Czone\HealthCare\Models\HospitalsSpeciality::class,
                                        HealthCareConstants::PERM_HOSPITALS_SPECIALITIES_VIEW
                                    ] )
                            ],

                                            [
                                'title' =>  'hospitals',
                                'url'   =>  url('/admin/HealthCare/hospitals/index'),
                                'matches' =>  'admin/HealthCare/hospitals/*',
                                'priority' => 1,
                                'permission' => \Auth::user()->can( 'accessRule', [
                                        \Czone\HealthCare\Models\Hospital::class,
                                        HealthCareConstants::PERM_HOSPITALS_VIEW
                                    ] )
                            ],

                                            [
                                'title' =>  'doctors_specialities',
                                'url'   =>  url('/admin/HealthCare/doctors_specialities/index'),
                                'matches' =>  'admin/HealthCare/doctors_specialities/*',
                                'priority' => 1,
                                'permission' => \Auth::user()->can( 'accessRule', [
                                        \Czone\HealthCare\Models\DoctorsSpeciality::class,
                                        HealthCareConstants::PERM_DOCTORS_SPECIALITIES_VIEW
                                    ] )
                            ],

                                            [
                                'title' =>  'hospitals_doctors',
                                'url'   =>  url('/admin/HealthCare/hospitals_doctors/index'),
                                'matches' =>  'admin/HealthCare/hospitals_doctors/*',
                                'priority' => 1,
                                'permission' => \Auth::user()->can( 'accessRule', [
                                        \Czone\HealthCare\Models\HospitalsDoctor::class,
                                        HealthCareConstants::PERM_HOSPITALS_DOCTORS_VIEW
                                    ] )
                            ],

                                            [
                                'title' =>  'doctors',
                                'url'   =>  url('/admin/HealthCare/doctors/index'),
                                'matches' =>  'admin/HealthCare/doctors/*',
                                'priority' => 1,
                                'permission' => \Auth::user()->can( 'accessRule', [
                                        \Czone\HealthCare\Models\Doctor::class,
                                        HealthCareConstants::PERM_DOCTORS_VIEW
                                    ] )
                            ],

                                            [
                                'title' =>  'specialities',
                                'url'   =>  url('/admin/HealthCare/specialities/index'),
                                'matches' =>  'admin/HealthCare/specialities/*',
                                'priority' => 1,
                                'permission' => \Auth::user()->can( 'accessRule', [
                                        \Czone\HealthCare\Models\Speciality::class,
                                        HealthCareConstants::PERM_SPECIALITIES_VIEW
                                    ] )
                            ],

                
                        ]

                    ]);

                });


        }

}
