<?php

namespace Czone\HealthCare\Models;use Czone\Core\Media\Traits\HasMedia;

use Czone\Core\Api\Traits\HasSlug;
use Czone\Core\Media\Models\Media;
class Doctor extends \Eloquent
{

use HasMedia, HasSlug;
            public $rules = [
            'title' => 'required|max:190',
            'degree' => 'required|max:1000',
            'description' => 'required',
            
            ];

            protected $unique = [
                'title',
                'slug'
            ];
        
            public static $fulltextColumns = ["title","slug","description"];
        
            public $attributes = [];
        
            public $fillable = ["title","slug","degree","description"];
        
            public $adminFillable = ["title","slug","degree","description"];
        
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
        