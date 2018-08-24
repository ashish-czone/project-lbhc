<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 24/8/18
 * Time: 12:15 PM
 */

namespace Czone\HealthCare\Controllers;

use Illuminate\Routing\Controller;
class HospitalsController extends Controller
{

    protected function index(){
        $term = \Request::input('term');

        $sortBy = \Request::input('sortBy', 'created_at');
        $sortDir = \Request::input('sortDir', 'DESC');

        //dd('sds');
        //return view('catalog::products.search_results', compact('products'));

        $hospitals = '';

        return view('HealthCare::hospitals.index', compact('hospitals'));
    }
}