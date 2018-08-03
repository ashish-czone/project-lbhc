<?php

namespace Czone\HealthCare\Models;class HospitalsSpeciality extends \Eloquent
{

            public $rules = [
            
            ];
        
            public $unique = [];
        
            public static $fulltextColumns = [];
        
            public $attributes = [];
        
            public $fillable = [];
        
            public $adminFillable = [];
        
            public $casts = [
            'hospital_id' => 'integer',
            'speciality_id' => 'integer',
            
            ];
        
        }  
        