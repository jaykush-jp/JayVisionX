<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Service;

class PricingController extends Controller
{
    public function index()
    {
        // Services that have at least one active package, each with those packages.
        $services = Service::active()
            ->whereHas('packages', fn ($q) => $q->where('is_active', true))
            ->with(['packages' => fn ($q) => $q->where('is_active', true)->orderBy('sort_order')])
            ->get();

        return view('frontend.pricing.index', compact('services'));
    }
}
