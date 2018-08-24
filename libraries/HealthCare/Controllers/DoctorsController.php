<?php

/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 23/8/18
 * Time: 5:53 PM
 */
namespace Czone\HealthCare\Controllers;

use Illuminate\Routing\Controller;
class DoctorsController extends Controller
{

    protected function searchDoctors(){
        $term = \Request::input('term');

        $sortBy = \Request::input('sortBy', 'created_at');
        $sortDir = \Request::input('sortDir', 'DESC');

        //dd('sds');
        //return view('catalog::products.search_results', compact('products'));

        $doctors = '';

        return view('HealthCare::doctors.index', compact('doctors'));
    }
}