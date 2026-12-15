@extends('frontend.layouts.app')
@section('meta_title', $page->meta_title ?? 'Our Services - JayVisionX Digital Growth & Technology Company')
@section('meta_description', $page->meta_description ?? 'Explore JayVisionX services: SEO, Google Ads, Meta Ads, Social Media, Website Development, App Development and more.')
@section('content')

<x-breadcrumb-ld :items="[
    ['name' => 'Home', 'url' => route('home')],
    ['name' => 'Services', 'url' => url()->current()],
]" />

<section class="page-banner">
    <div class="page-banner-overlay"></div>
    <div class="container">
        <div class="page-banner-content" data-aos="fade-up">
            <h1>Our Services</h1>
            <p>Complete Digital Marketing & IT Solutions for Business Growth</p>
            <nav class="breadcrumb-nav">
                <a href="{{ route('home') }}">Home</a>
                <i class="fas fa-chevron-right"></i>
                <span>Services</span>
            </nav>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <span class="section-badge">What We Offer</span>
            <h2 class="section-title">End-to-End Digital Solutions</h2>
            <p class="section-subtitle">From SEO to App Development, we cover every aspect of your digital growth journey.</p>
        </div>
        <div class="services-grid-full">
            @foreach($services as $service)
            @php
                $feats = is_array($service->features) ? array_slice(array_filter($service->features), 0, 4) : [];
            @endphp
            <article class="service-card-full" data-aos="fade-up" data-aos-delay="{{ ($loop->index % 3) * 70 }}">
                <div class="scf-media">
                    @if($service->image)
                        <img src="{{ $service->image_url }}" alt="{{ $service->title }}" loading="lazy">
                    @else
                        <span class="scf-icon"><i class="fas {{ $service->icon ?? 'fa-star' }}"></i></span>
                    @endif
                    @if($service->category)<span class="scf-badge">{{ $service->category }}</span>@endif
                </div>
                <div class="scf-body">
                    <h3 class="scf-title">{{ $service->title }}</h3>
                    @if($service->short_description)
                        <p class="scf-desc">{{ $service->short_description }}</p>
                    @endif
                    @if(count($feats))
                    <ul class="scf-feats">
                        @foreach($feats as $f)
                        <li><i class="fas fa-circle-check"></i><span>{{ $f }}</span></li>
                        @endforeach
                    </ul>
                    @endif
                </div>
                <div class="scf-foot">
                    <a href="{{ route('services.show', $service->slug) }}" class="scf-link">
                        View Details <i class="fas fa-arrow-right"></i>
                    </a>
                    @if($service->starting_price)
                    <span class="scf-price">From <b>&#8377;{{ number_format($service->starting_price, 0) }}</b></span>
                    @endif
                </div>
            </article>
            @endforeach
        </div>
    </div>
</section>

<!-- CTA -->
<section class="section cta-section">
    <div class="cta-bg-overlay"></div>
    <div class="container">
        <div class="cta-inner" data-aos="zoom-in">
            <div class="cta-content">
                <h2>Not Sure Which Service You Need?</h2>
                <p>Talk to our experts and get a free consultation. We'll help you find the right solution for your business goals.</p>
                <a href="{{ route('contact') }}" class="btn btn-white btn-lg">Get Free Consultation <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>
    </div>
</section>
@endsection
