<?php

namespace App\Http\Controllers\FrontendController;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * All HomePage Function Include
     * 
     */

    // Home One 
    public function indexOne(){
        $services = Service::where('is_active', true)->get();
        $bodyClass = 'home-14';
        return view('frontend.homes.indexOne', compact('services', 'bodyClass'));
    }
    // Home Two 
    public function indexTwo(){
        $bodyClass = '';
        return view('frontend.homes.indexTwo', compact('bodyClass'));
    }
    // Home Three 
    public function indexThree(){
        $bodyClass = '';
        return view('frontend.homes.indexThree', compact('bodyClass'));
    }
    // Home Four 
    public function indexFour(){
        $bodyClass = '';
        return view('frontend.homes.indexFour', compact('bodyClass'));
    }
    // Home Five 
    public function indexFive(){
        $bodyClass = 'body-bg-color';
        return view('frontend.homes.indexFive', compact('bodyClass'));
    }
}
