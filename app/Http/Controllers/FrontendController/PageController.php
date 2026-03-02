<?php

namespace App\Http\Controllers\FrontendController;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\DemandeService;

class PageController extends Controller
{
    // About 
    public function about(){
        $bodyClass = '';
        return view('frontend.pages.about', compact('bodyClass'));
    }
    // Pricing 
    public function pricing(){
        $bodyClass = '';
        return view('frontend.pages.pricing', compact('bodyClass'));
    }
    // pricingPackage 
    public function pricingPackage(){
        $bodyClass = '';
        return view('frontend.pages.pricingPackage', compact('bodyClass'));
    }
    // Partner 
    public function partner(){
        $bodyClass = '';
        return view('frontend.pages.partner', compact('bodyClass'));
    }
    // Blog 
    public function blog(){
        $bodyClass = '';
        return view('frontend.pages.blog', compact('bodyClass'));
    }
    // blogGrid 
    public function blogGrid(){
        $bodyClass = '';
        return view('frontend.pages.blogGrid', compact('bodyClass'));
    }
    // blogList 
    public function blogList(){
        $bodyClass = '';
        return view('frontend.pages.blogList', compact('bodyClass'));
    }
    // blogDetails 
    public function blogDetails(){
        $bodyClass = '';
        return view('frontend.pages.blogDetails', compact('bodyClass'));
    }
    // Team 
    public function team(){
        $bodyClass = '';
        return view('frontend.pages.team', compact('bodyClass'));
    }
    // teamOne 
    public function teamOne(){
        $bodyClass = '';
        return view('frontend.pages.teamOne', compact('bodyClass'));
    }
    // teamTwo 
    public function teamTwo(){
        $bodyClass = '';
        return view('frontend.pages.teamTwo', compact('bodyClass'));
    }
    // teamDetails 
    public function teamDetails(){
        $bodyClass = '';
        return view('frontend.pages.teamDetails', compact('bodyClass'));
    }
    // service 
    public function service(){
        $bodyClass = '';
        return view('frontend.pages.service', compact('bodyClass'));
    }
    // serviceOne 
    public function serviceOne(){
        $bodyClass = '';
        return view('frontend.pages.serviceOne', compact('bodyClass'));
    }
    // serviceTwo 
    public function serviceTwo(){
        $bodyClass = '';
        return view('frontend.pages.serviceTwo', compact('bodyClass'));
    }
    // serviceThree 
    public function serviceThree(){
        $bodyClass = '';
        return view('frontend.pages.serviceThree', compact('bodyClass'));
    }
    // serviceFour 
    public function serviceFour(){
        $bodyClass = '';
        return view('frontend.pages.serviceFour', compact('bodyClass'));
    }
    // serviceDetails 
    public function serviceDetails(){
        $bodyClass = '';
        return view('frontend.pages.serviceDetails', compact('bodyClass'));
    }

    public function demandeService(Request $request) {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email',
            'contact' => 'required|string|max:20',
            'service' => 'required|string',
            'pack' => 'required|string',
            'other_pack' => 'nullable|string',
            'message' => 'nullable|string',
        ]);
    
        // Si pack == Autre → prendre other_pack
        if ($validated['pack'] === 'Autre' && !empty($validated['other_pack'])) {
            $validated['pack'] = $validated['other_pack'];
        }
    
        Mail::to('n.yche@devcreativ.com')->send(new DemandeService($validated));
    
        return back()->with('success', 'Votre demande a été envoyée par e-mail avec succès !');
    }
    // Project 
    public function project(){
        $bodyClass = '';
        return view('frontend.pages.project', compact('bodyClass'));
    }
    // projectOne 
    public function projectOne(){
        $bodyClass = '';
        return view('frontend.pages.projectOne', compact('bodyClass'));
    }
    // projectTwo 
    public function projectTwo(){
        $bodyClass = '';
        return view('frontend.pages.projectTwo', compact('bodyClass'));
    }
    // projectDetails 
    public function projectDetails(){
        $bodyClass = '';
        return view('frontend.pages.projectDetails', compact('bodyClass'));
    }
    // Faq 
    public function faq(){
        $bodyClass = '';
        return view('frontend.pages.faq', compact('bodyClass'));
    }
    // Contact 
    public function contact(){
        $bodyClass = '';
        return view('frontend.pages.contact', compact('bodyClass'));
    }
}