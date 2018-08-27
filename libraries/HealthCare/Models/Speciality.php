<?php

namespace Czone\HealthCare\Models;

use Czone\Core\Api\Traits\HasSlug;
class Speciality extends \Eloquent
{
    use HasSlug;
            public $rules = [
            'title' => 'required|max:190',
            'description' => 'required',
            
            ];

            protected $unique = [
                'title',
                'slug'
            ];
        
            public static $fulltextColumns = ["title","slug","description"];
        
            public $attributes = [];
        
            public $fillable = ["title","slug","description"];
        
            public $adminFillable = ["title","slug","description"];
        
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
        