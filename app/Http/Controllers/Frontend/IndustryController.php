<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Industry;
use App\Models\Service;

class IndustryController extends Controller
{
    public function index()
    {
        $industries = Industry::active()->get();
        return view('frontend.industries.index', compact('industries'));
    }

    public function show($slug)
    {
        $industry = Industry::where('slug', $slug)->where('is_active', true)->firstOrFail();
        $services = Service::active()->take(6)->get();
        return view('frontend.industries.show', compact('industry', 'services'));
    }
}
