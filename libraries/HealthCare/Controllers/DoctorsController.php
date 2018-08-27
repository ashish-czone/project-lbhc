<?php

/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 23/8/18
 * Time: 5:53 PM
 */
namespace Czone\HealthCare\Controllers;

use Czone\HealthCare\Models\Doctor;
use Illuminate\Routing\Controller;
class DoctorsController extends Controller
{

    protected function index(){

        //dd(\Request::input('filters', []));
        $sortBy = \Request::input('sortBy', 'created_at');
        $sortDir = \Request::input('sortDir', 'DESC');
        $doctors = Doctor::with('avatar')
            ->with('specialities')
            ->applyFilters(\Request::input('filters', []))
            ->orderBy($sortBy, $sortDir)
            ->paginate()
        ;
        //dd($doctors);
        return view('HealthCare::doctors.index', compact('doctors'));
    }

    protected function profile($slug){

        $doctor = Doctor::with('avatar')
            ->with('specialities')
            ->where('slug', $slug)
            ->firstOrFail();
        return view('HealthCare::doctors.profile', compact('doctor'));
    }
}