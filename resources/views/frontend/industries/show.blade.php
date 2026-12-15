@extends('frontend.layouts.app')
@section('meta_title', ($industry->meta_title ?: $industry->name . ' — Digital Marketing and Web Solutions') . ' | JayVisionX')
@section('meta_description', $industry->meta_description ?: ($industry->short_description ?: 'JayVisionX helps ' . $industry->name . ' businesses in Delhi NCR grow with tailored digital marketing, SEO and web development.'))
@section('meta_keywords', $industry->meta_keywords)
@if($industry->image_url)
@section('og_image', $industry->image_url)
@endif
@section('content')

<x-breadcrumb-ld :items="[
    ['name' => 'Home', 'url' => route('home')],
    ['name' => 'Industries We Serve', 'url' => route('industries')],
    ['name' => $industry->name, 'url' => url()->current()],
]" />

@php
    $industrySchema = [
        '@context' => 'https://schema.org',
        '@type' => 'Service',
        'name' => 'Digital Marketing for ' . $industry->name,
        'serviceType' => $industry->name,
        'description' => $industry->short_description ?: strip_tags((string) $industry->description),
        'provider' => [
            '@type' => 'Organization',
            'name' => 'JayVisionX',
            'url' => url('/'),
        ],
        'areaServed' => ['Noida', 'Greater Noida', 'Delhi', 'Gurugram', 'Ghaziabad', 'Delhi NCR'],
        'url' => url()->current(),
    ];
    if ($industry->image_url) {
        $industrySchema['image'] = $industry->image_url;
    }
@endphp
<x-json-ld :data="$industrySchema" />

<section class="page-banner">
    <div class="page-banner-overlay"></div>
    <div class="container">
        <div class="page-banner-content" data-aos="fade-up">
            @if($industry->icon)<span class="page-banner-badge"><i class="{{ $industry->icon }}"></i></span>@endif
            <h1>{{ $industry->name }}</h1>
            @if($industry->short_description)<p>{{ $industry->short_description }}</p>@endif
            <nav class="breadcrumb-nav">
                <a href="{{ route('home') }}">Home</a>
                <i class="fas fa-chevron-right"></i>
                <a href="{{ route('industries') }}">Industries</a>
                <i class="fas fa-chevron-right"></i>
                <span>{{ $industry->name }}</span>
            </nav>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="service-detail-grid">
            <!-- Main -->
            <div class="service-detail-main" data-aos="fade-up">
                @if($industry->image)
                    <img src="{{ $industry->image_url }}" alt="{{ $industry->name }}" class="service-detail-img" loading="lazy">
                @endif

                @if($industry->description)
                    <div class="service-detail-content">{!! $industry->description !!}</div>
                @endif

                @if(!empty($industry->solutions))
                <div class="service-features-box">
                    <h3>How We Help {{ $industry->name }}</h3>
                    <ul class="service-features-list">
                        @foreach($industry->solutions as $point)
                        <li><i class="fas fa-circle-check"></i> {{ $point }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <div class="service-features-box">
                    <h3>Serving {{ $industry->name }} Across Delhi NCR</h3>
                    <p>We work with {{ $industry->name }} businesses in Noida, Greater Noida, Delhi, Gurugram,
                       Ghaziabad and across Delhi NCR — combining local market understanding with reliable,
                       result-focused digital marketing and web development.</p>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="service-detail-sidebar" data-aos="fade-left" data-aos-delay="150">
                <div class="sidebar-card cta-sidebar">
                    <h3>Grow Your {{ $industry->name }} Business</h3>
                    <p>Get a free consultation and a custom plan built for your industry.</p>
                    <a href="{{ route('contact') }}" class="btn btn-primary btn-full">Get Free Quote</a>
                    <a href="https://wa.me/{{ \App\Models\Setting::get('whatsapp_number','919999999999') }}?text={{ urlencode('I run a ' . $industry->name . ' business and need digital marketing help.') }}" target="_blank" class="btn btn-whatsapp-lg btn-full mt-2">
                        <i class="fab fa-whatsapp"></i> WhatsApp Us
                    </a>
                </div>
                @if($services->count())
                <div class="sidebar-card">
                    <h4>Our Services</h4>
                    <ul class="sidebar-services-list">
                        @foreach($services as $s)
                        <li><a href="{{ route('services.show', $s->slug) }}"><i class="fas {{ $s->icon ?? 'fa-star' }}"></i> {{ $s->title }}</a></li>
                        @endforeach
                    </ul>
                </div>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection
