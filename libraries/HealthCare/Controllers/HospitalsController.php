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

        $query = Hospital::with('images')
            ->orderBy($sortBy, $sortDir)
        ;
        if($slug){
            $query->where('slug', $slug);
        }
        $hospital = $query->firstOrFail();
        $hospitals = Hospital::with('featured')
            ->orderBy($sortBy, $sortDir)
            ->paginate()
        ;
        //var_dump(@$hospital->images[0]);exit;
        //dd($hospital, $hospitals);
        return view('HealthCare::hospitals.index', compact('hospital', 'hospitals'));
    }
}