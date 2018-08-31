<?php

namespace Czone\HealthCare\Controllers\Admin;
use Illuminate\Routing\Controller;
use Czone\Core\Api\CrudControllerTrait;
use Illuminate\Http\Request;

class DoctorsAdminController extends Controller
{

        use CrudControllerTrait;

        protected $saveRelations = [

                        'specialities',
                        'hospitals',
                        'avatar',
                ];



}