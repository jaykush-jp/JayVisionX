@extends('frontend.layouts.app')
@section('meta_title', 'Industries We Serve - Digital Marketing for Every Business | JayVisionX')
@section('meta_description', 'JayVisionX delivers tailored digital marketing, SEO and web development for businesses across Delhi NCR — serving a wide range of industries. See how we can help yours.')
@section('content')

<x-breadcrumb-ld :items="[
    ['name' => 'Home', 'url' => route('home')],
    ['name' => 'Industries We Serve', 'url' => url()->current()],
]" />

<section class="page-banner">
    <div class="page-banner-overlay"></div>
    <div class="container">
        <div class="page-banner-content" data-aos="fade-up">
            <h1>Industries We Serve</h1>
            <p>Tailored Digital Growth Solutions for Your Industry in Delhi NCR</p>
            <nav class="breadcrumb-nav">
                <a href="{{ route('home') }}">Home</a>
                <i class="fas fa-chevron-right"></i>
                <span>Industries We Serve</span>
            </nav>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <span class="section-badge">Who We Help</span>
            <h2 class="section-title">Digital Solutions for Every Industry</h2>
            <p class="section-subtitle">Every business is different. We tailor our strategy to the way your industry actually wins customers.</p>
        </div>

        @if($industries->count())
        <div class="services-grid-full">
            @foreach($industries as $industry)
            <article class="service-card-full" data-aos="fade-up" data-aos-delay="{{ ($loop->index % 3) * 70 }}">
                <div class="scf-media">
                    @if($industry->image)
                        <img src="{{ $industry->image_url }}" alt="{{ $industry->name }}" loading="lazy">
                    @else
                        <span class="scf-icon"><i class="{{ $industry->icon ?: 'fas fa-building' }}"></i></span>
                    @endif
                </div>
                <div class="scf-body">
                    <h3 class="scf-title">{{ $industry->name }}</h3>
                    @if($industry->short_description)
                        <p class="scf-desc">{{ $industry->short_description }}</p>
                    @endif
                </div>
                <div class="scf-foot">
                    <a href="{{ route('industries.show', $industry->slug) }}" class="scf-link">
                        View Details <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </article>
            @endforeach
        </div>
        @else
        <p class="text-center" style="color:#5a6b85">Industry pages are coming soon. <a href="{{ route('contact') }}">Contact us</a> to discuss your business.</p>
        @endif
    </div>
</section>

<!-- CTA -->
<section class="section cta-section">
    <div class="cta-bg-overlay"></div>
    <div class="container">
        <div class="cta-inner" data-aos="zoom-in">
            <div class="cta-content">
                <h2>Don't See Your Industry?</h2>
                <p>We work with businesses of every kind across Delhi NCR. Tell us about yours and we'll build a strategy that fits.</p>
                <a href="{{ route('contact') }}" class="btn btn-white btn-lg">Get Free Consultation <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>
    </div>
</section>
@endsection
