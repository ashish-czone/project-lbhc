<?php

namespace Czone\HealthCare\Models;

use Czone\Core\Api\Traits\HasSlug;
use Czone\Core\Media\Traits\HasMedia;
use Czone\Core\Media\Models\Media;
class Speciality extends \Eloquent
{
    use HasMedia, HasSlug;
            public $rules = [
            'title' => 'required|max:190',
            'description' => 'required',
            'short_description' => 'required',
            ];

            protected $unique = [
                'title',
                'slug'
            ];
        
            public static $fulltextColumns = ["title","slug","description", "short_description"];
        
            public $attributes = [];
        
            public $fillable = ["title","slug","description","short_description"];
        
            public $adminFillable = ["title","slug","description","short_description"];
        
            public $casts = [
            'title' => 'text',
            'description' => 'editor',
            'short_description' => 'editor',
            ];

        public function hospitals(){
            
            $modelClass = \Illuminate\Database\Eloquent\Relations\Relation::$morphMap['hospitals'];
                return $this->belongsToMany($modelClass, 'hospitals_specialities');
        }
        public function doctors(){
            
            $modelClass = \Illuminate\Database\Eloquent\Relations\Relation::$morphMap['doctors'];
                return $this->belongsToMany($modelClass, 'doctors_specialities');
        }

        public function image(){
            return $this->morphOne(Media::class, 'uploadable')->where('type', 'image');
        }
}
        