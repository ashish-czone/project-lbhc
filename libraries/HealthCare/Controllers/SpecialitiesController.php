<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 24/8/18
 * Time: 12:16 PM
 */

namespace Czone\HealthCare\Controllers;

use Czone\HealthCare\Models\Speciality;
use Illuminate\Routing\Controller;
class SpecialitiesController extends Controller
{

    protected function index(){

        $sortBy = \Request::input('sortBy', 'created_at');
        $sortDir = \Request::input('sortDir', 'DESC');

        $specialities = Speciality::with('image')
            ->orderBy($sortBy, $sortDir)
            ->paginate()
        ;
        // dd($specialities);
        return view('HealthCare::specialities.index', compact('specialities'));
    }

    protected function detail($slug){

        $speciality = Speciality::with('image')
            ->where('slug', $slug)
            ->firstOrFail();
        ;
        //dd($speciality);
        return view('HealthCare::specialities.detail', compact('speciality'));

    }

}