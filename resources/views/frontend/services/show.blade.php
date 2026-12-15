@extends('frontend.layouts.app')
@section('meta_title', ($service->meta_title ?? $service->title) . ' - JayVisionX')
@section('meta_description', $service->meta_description ?? $service->short_description)
@section('og_image', $service->image_url)
@section('jvx_view', 'service_view')
@section('jvx_ref', $service->slug)
@section('content')

<x-breadcrumb-ld :items="[
    ['name' => 'Home', 'url' => route('home')],
    ['name' => 'Services', 'url' => route('services')],
    ['name' => $service->title, 'url' => url()->current()],
]" />
@php
    $serviceSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'Service',
        'name' => $service->title,
        'serviceType' => $service->title,
        'description' => (string) \Illuminate\Support\Str::limit(strip_tags((string) ($service->meta_description ?: ($service->short_description ?: $service->description))), 300),
        'provider' => ['@type' => 'Organization', 'name' => 'JayVisionX', 'url' => url('/')],
        'areaServed' => ['Noida', 'Greater Noida', 'Delhi', 'Gurugram', 'Ghaziabad', 'Delhi NCR'],
        'url' => url()->current(),
    ];
    if ($service->image_url) {
        $serviceSchema['image'] = $service->image_url;
    }
@endphp
<x-json-ld :data="$serviceSchema" />

<section class="page-banner">
    <div class="page-banner-overlay"></div>
    <div class="container">
        <div class="page-banner-content" data-aos="fade-up">
            <span class="page-banner-badge"><i class="fas {{ $service->icon ?? 'fa-star' }}"></i></span>
            <h1>{{ $service->title }}</h1>
            <p>{{ $service->short_description }}</p>
            <nav class="breadcrumb-nav">
                <a href="{{ route('home') }}">Home</a>
                <i class="fas fa-chevron-right"></i>
                <a href="{{ route('services') }}">Services</a>
                <i class="fas fa-chevron-right"></i>
                <span>{{ $service->title }}</span>
            </nav>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="service-detail-grid">
            <div class="service-detail-main" data-aos="fade-right">
                @if($service->image)
                <img src="{{ $service->image_url }}" alt="{{ $service->title }}" class="service-detail-img" loading="lazy">
                @endif
                <div class="service-detail-content">
                    {!! $service->description !!}
                </div>
                @if($service->features && count($service->features) > 0)
                <div class="service-features-box">
                    <h3>Key Features & Benefits</h3>
                    <ul class="service-features-list">
                        @foreach($service->features as $feature)
                        <li><i class="fas fa-check-circle"></i> {{ $feature }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                @if(!empty($service->deliverables))
                <div class="service-features-box">
                    <h3>What You Get</h3>
                    <ul class="service-features-list">
                        @foreach($service->deliverables as $d)
                        <li><i class="fas fa-box-open"></i> {{ $d }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                @if(!empty($service->tech_stack))
                <div class="service-features-box">
                    <h3>Technologies We Use</h3>
                    <ul class="service-features-list">
                        @foreach($service->tech_stack as $t)
                        <li><i class="fas fa-code"></i> {{ $t }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                @if(!empty($service->exclusions))
                <div class="service-features-box">
                    <h3>What's Not Included</h3>
                    <ul class="service-features-list">
                        @foreach($service->exclusions as $x)
                        <li><i class="fas fa-times-circle"></i> {{ $x }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <div class="service-features-box">
                    <h3>Serving Businesses Across Delhi NCR</h3>
                    <p>We provide {{ $service->title }} for startups, small businesses and enterprises in
                       Noida, Greater Noida, Delhi, Gurugram, Ghaziabad and across Delhi NCR — combining
                       local market understanding with reliable, on-time delivery.</p>
                </div>

                @php $gallery = is_array($service->gallery) ? $service->gallery : []; @endphp
                @if(!empty($gallery))
                <div class="service-gallery">
                    <h3>Gallery</h3>
                    <div class="service-gallery-grid">
                        @foreach($gallery as $g)
                        <a href="{{ asset('storage/'.$g) }}" target="_blank" rel="noopener" class="service-gallery-item">
                            <img src="{{ asset('storage/'.$g) }}" alt="{{ $service->title }} image" loading="lazy">
                        </a>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
            <div class="service-detail-sidebar" data-aos="fade-left" data-aos-delay="150">
                <div class="sidebar-card cta-sidebar">
                    <h3>Get This Service</h3>
                    <p>Ready to get started? Contact us for a free consultation and custom quote.</p>
                    <a href="{{ route('contact') }}#service={{ rawurlencode($service->title) }}" class="btn btn-primary btn-full">Get Free Quote</a>
                    <a href="https://wa.me/{{ \App\Models\Setting::get('whatsapp_number','919999999999') }}?text=I'm interested in {{ urlencode($service->title) }}" target="_blank" class="btn btn-whatsapp-lg btn-full mt-2">
                        <i class="fab fa-whatsapp"></i> WhatsApp Us
                    </a>
                </div>
                <div class="sidebar-card">
                    <h4>Other Services</h4>
                    <ul class="sidebar-services-list">
                        @foreach($related as $r)
                        <li><a href="{{ route('services.show', $r->slug) }}"><i class="fas {{ $r->icon ?? 'fa-star' }}"></i> {{ $r->title }}</a></li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

@if($packages->count() > 0)
<section class="section" style="background:var(--light-bg)">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <span class="section-badge">Pricing</span>
            <h2 class="section-title">{{ $service->title }} Packages</h2>
            <p class="section-subtitle">Transparent, flexible plans. Need something custom? Just ask for a tailored quote.</p>
        </div>
        <div class="pricing-grid">
            @foreach($packages as $pkg)
                <x-pricing-card :package="$pkg" />
            @endforeach
        </div>
    </div>
</section>
@endif

@if($industries->count() > 0)
<section class="section">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <span class="section-badge">Industries</span>
            <h2 class="section-title">Industries We Serve</h2>
            <p class="section-subtitle">We deliver {{ $service->title }} tailored to the needs of businesses across these sectors.</p>
        </div>
        <div style="display:flex;flex-wrap:wrap;gap:12px;justify-content:center;max-width:820px;margin:0 auto" data-aos="fade-up">
            @foreach($industries as $ind)
                <a href="{{ route('industries.show', $ind->slug) }}" class="btn btn-outline-primary">
                    @if($ind->icon)<i class="{{ $ind->icon }}"></i> @endif{{ $ind->name }}
                </a>
            @endforeach
            <a href="{{ route('industries') }}" class="btn btn-primary">View all industries</a>
        </div>
    </div>
</section>
@endif

@if($faqs->count() > 0)
<section class="section faqs-section">
    <div class="container">
        <div class="faqs-header" style="text-align:center;max-width:640px;margin:0 auto 32px" data-aos="fade-up">
            <span class="section-badge">FAQs</span>
            <h2>Frequently Asked Questions</h2>
            <p>Common questions about our {{ $service->title }} service.</p>
        </div>
        <div class="faqs-list" style="max-width:820px;margin:0 auto" data-aos="fade-up">
            @foreach($faqs as $faq)
            <div class="faq-item">
                <button class="faq-question">
                    {{ $faq->question }}
                    <i class="fas fa-plus faq-icon"></i>
                </button>
                <div class="faq-answer">
                    <p>{{ $faq->answer }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
<x-json-ld :data="[
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => $faqs->map(fn ($f) => [
        '@type' => 'Question',
        'name' => $f->question,
        'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f->answer],
    ])->values()->all(),
]" />
@endif
@endsection
