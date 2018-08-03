<?php

namespace Czone\HealthCare\Models;use Czone\Core\Media\Traits\HasMedia;
use Czone\Core\Media\Models\Media;
class Doctor extends \Eloquent
{

use HasMedia;
            public $rules = [
            'title' => 'required|max:190',
            'degree' => 'required|max:1000',
            'description' => 'required',
            
            ];
        
            public $unique = [];
        
            public static $fulltextColumns = ["title","description"];
        
            public $attributes = [];
        
            public $fillable = ["title","degree","description"];
        
            public $adminFillable = ["title","degree","description"];
        
            public $casts = [
            'title' => 'text',
            'degree' => 'text',
            'description' => 'editor',
            
            ];
        
        public function specialities(){
            
            $modelClass = \Illuminate\Database\Eloquent\Relations\Relation::$morphMap['specialities'];
                return $this->belongsToMany($modelClass, 'doctors_specialities');
        }
        public function hospitals(){
            
            $modelClass = \Illuminate\Database\Eloquent\Relations\Relation::$morphMap['hospitals'];
                return $this->belongsToMany($modelClass, 'hospitals_doctors');
        }
        public function avatar(){
            return $this->morphOne(Media::class, 'uploadable')->where('type', 'avatar');
        }
            
        }  
        