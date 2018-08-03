<?php

namespace Czone\HealthCare\Models;class DoctorsSpeciality extends \Eloquent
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
            'speciality_id' => 'integer',
            
            ];
        
        }  
        