<?php

namespace Czone\HealthCare\Models;class Speciality extends \Eloquent
{

            public $rules = [
            'title' => 'required|max:190',
            'description' => 'required',
            
            ];
        
            public $unique = ["title"];
        
            public static $fulltextColumns = ["title","description"];
        
            public $attributes = [];
        
            public $fillable = ["title","description"];
        
            public $adminFillable = ["title","description"];
        
            public $casts = [
            'title' => 'text',
            'description' => 'editor',
            
            ];
        
        public function hospitals(){
            
            $modelClass = \Illuminate\Database\Eloquent\Relations\Relation::$morphMap['hospitals'];
                return $this->belongsToMany($modelClass, 'hospitals_specialities');
        }
        public function doctors(){
            
            $modelClass = \Illuminate\Database\Eloquent\Relations\Relation::$morphMap['doctors'];
                return $this->belongsToMany($modelClass, 'doctors_specialities');
        }
        }  
        