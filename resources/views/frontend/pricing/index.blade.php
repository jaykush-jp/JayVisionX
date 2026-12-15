@extends('frontend.layouts.app')
@section('meta_title', 'Pricing & Packages - Transparent Rates for Every Service | JayVisionX')
@section('meta_description', 'Explore JayVisionX pricing and packages for SEO, Google Ads, web and app development and more. Flexible plans for businesses in Delhi NCR — or get a custom quote.')
@section('content')

<x-breadcrumb-ld :items="[
    ['name' => 'Home', 'url' => route('home')],
    ['name' => 'Pricing', 'url' => url()->current()],
]" />

<section class="page-banner">
    <div class="page-banner-overlay"></div>
    <div class="container">
        <div class="page-banner-content" data-aos="fade-up">
            <h1>Pricing &amp; Packages</h1>
            <p>Transparent, flexible plans — pick what fits, or request a custom quote</p>
            <nav class="breadcrumb-nav">
                <a href="{{ route('home') }}">Home</a>
                <i class="fas fa-chevron-right"></i>
                <span>Pricing</span>
            </nav>
        </div>
    </div>
</section>

@if($services->count())
    @foreach($services as $service)
    <section class="section" style="{{ $loop->even ? 'background:var(--light-bg)' : '' }}">
        <div class="container">
            <div class="section-header" data-aos="fade-up">
                @if($service->icon)<span class="section-badge"><i class="fas {{ $service->icon }}"></i> {{ $service->category ?: 'Service' }}</span>@endif
                <h2 class="section-title">{{ $service->title }}</h2>
                @if($service->short_description)<p class="section-subtitle">{{ $service->short_description }}</p>@endif
            </div>
            <div class="pricing-grid">
                @foreach($service->packages as $pkg)
                    <x-pricing-card :package="$pkg" />
                @endforeach
            </div>
            <div style="text-align:center;margin-top:24px">
                <a href="{{ route('services.show', $service->slug) }}" class="btn btn-outline">View {{ $service->title }} Details <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>
    </section>
    @endforeach
@else
    <section class="section">
        <div class="container">
            <p class="text-center" style="color:var(--text-muted)">Our packages are being updated. <a href="{{ route('contact') }}">Contact us</a> for a custom quote.</p>
        </div>
    </section>
@endif

<!-- CTA -->
<section class="section cta-section">
    <div class="cta-bg-overlay"></div>
    <div class="container">
        <div class="cta-inner" data-aos="zoom-in">
            <div class="cta-content">
                <h2>Need a Custom Package?</h2>
                <p>Every business is different. Tell us your goals and budget, and we'll build a plan that fits.</p>
                <a href="{{ route('contact') }}" class="btn btn-white btn-lg">Request a Custom Quote <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>
    </div>
</section>
@endsection
