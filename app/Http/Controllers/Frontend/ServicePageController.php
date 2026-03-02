<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Service;

class ServicePageController extends Controller
{
    public function webDevelopment()
    {
        $service = Service::where('title', 'Création de site web')
            ->with(['servicePacks' => function($query) {
                $query->where('is_active', true);
            }])
            ->firstOrFail();
        return view('frontend.pages.service', compact('service'));
    }

    public function googleAds()
    {
        $service = Service::where('title', 'Google Ads')
            ->with(['servicePacks' => function($query) {
                $query->where('is_active', true);
            }])
            ->firstOrFail();
        return view('frontend.pages.serviceOne', compact('service'));
    }

    public function metaAds()
    {
        $service = Service::where('title', 'Meta Ads')
            ->with(['servicePacks' => function($query) {
                $query->where('is_active', true);
            }])
            ->firstOrFail();
        return view('frontend.pages.serviceTwo', compact('service'));
    }

    public function communityManagement()
    {
        $service = Service::where('title', 'Community Management')
            ->with(['servicePacks' => function($query) {
                $query->where('is_active', true);
            }])
            ->firstOrFail();
        return view('frontend.pages.serviceThree', compact('service'));
    }

    public function rebranding()
    {
        $service = Service::where('title', 'Rebranding & Identité Visuelle')
            ->with(['servicePacks' => function($query) {
                $query->where('is_active', true);
            }])
            ->firstOrFail();
        return view('frontend.pages.serviceFour', compact('service'));
    }

    public function maintenance()
    {
        $service = Service::where('title', 'Maintenance & Support Technique')
            ->with(['servicePacks' => function($query) {
                $query->where('is_active', true);
            }])
            ->firstOrFail();
        return view('frontend.pages.serviceDetails', compact('service'));
    }
} 