<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 24/8/18
 * Time: 12:15 PM
 */

namespace Czone\HealthCare\Controllers;

use Czone\HealthCare\Models\Hospital;
use Illuminate\Routing\Controller;
class HospitalsController extends Controller
{

    protected function index($slug = null){

        $sortBy = \Request::input('sortBy', 'created_at');
        $sortDir = \Request::input('sortDir', 'DESC');

        $hospitals = Hospital::with('featured')
            ->with('images')
            ->orderBy($sortBy, $sortDir)
            ->paginate()
        ;
        //var_dump($hospitals->toARray(), $slug);exit;
        //dd($hospitals);
        //var_dump($hospitals);exit;
        return view('HealthCare::hospitals.index', compact('hospitals'));
    }
}