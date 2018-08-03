<?php

namespace Czone\HealthCare\Controllers\Admin;
use Illuminate\Routing\Controller;
use Czone\Core\Api\CrudControllerTrait;
use Illuminate\Http\Request;

class HospitalsAdminController extends Controller
{

        use CrudControllerTrait;

        protected $saveRelations = [

                        'doctors',
                        'specialities',
                        'featured',
                        'images',
                ];

}