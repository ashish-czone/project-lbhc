<?php

namespace Czone\HealthCare\Models;use Czone\Core\Media\Traits\HasMedia;
use Czone\Core\Media\Models\Media;
class Hospital extends \Eloquent
{

use HasMedia;
            public $rules = [
            'title' => 'required|max:190',
            'address' => 'required',
            'description' => 'required',
            'short_description' => 'required',
            ];
        
            public $unique = [];
        
            public static $fulltextColumns = ["title","address","description","short_description"];
        
            public $attributes = [];
        
            public $fillable = ["title","address","description","short_description"];
        
            public $adminFillable = ["title","address","description","short_description"];
        
            public $casts = [
            'title' => 'text',
            'description' => 'editor',
            
            ];
        
        public function doctors(){
            
            $modelClass = \Illuminate\Database\Eloquent\Relations\Relation::$morphMap['doctors'];
                return $this->belongsToMany($modelClass, 'hospitals_doctors');
        }
        public function specialities(){
            
            $modelClass = \Illuminate\Database\Eloquent\Relations\Relation::$morphMap['specialities'];
                return $this->belongsToMany($modelClass, 'hospitals_specialities');
        }
        public function featured(){
            return $this->morphMany(Media::class, 'uploadable')->where('type', 'featured');
        }
            
        public function images(){
            return $this->morphMany(Media::class, 'uploadable')->where('type', 'image');
        }
            
        }  
        