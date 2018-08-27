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
        $term = \Request::input('term');

        $sortBy = \Request::input('sortBy', 'created_at');
        $sortDir = \Request::input('sortDir', 'DESC');

        //dd('sds');
        //return view('catalog::products.search_results', compact('products'));

        $doctors = Doctor::with('avatar')
            ->with('specialities')
            ->applyFilters(\Request::input('filters', []))
            ->orderBy($sortBy, $sortDir)
            ->paginate();
        //dd($doctors);
        //var_dump($doctors[0]->specialities->toArray(), $doctors->toArray());exit;

        return view('HealthCare::doctors.index', compact('doctors'));
    }

    protected function profile($id){

        $doctor = Doctor::with('avatar')
            ->with('specialities')
            ->where('id', $id)
            ->firstOrFail();
        return view('HealthCare::doctors.profile', compact('doctor'));
    }
}