<?php

namespace Czone\HealthCare\Models;class HospitalsDoctor extends \Eloquent
{

            public $rules = [
            
            ];
        
            public $unique = [];
        
            public static $fulltextColumns = [];
        
            public $attributes = [];
        
            public $fillable = [];
        
            public $adminFillable = [];
        
            public $casts = [
            'doctor_id' => 'integer',
            'hospital_id' => 'integer',
            
            ];
        
        }  
        