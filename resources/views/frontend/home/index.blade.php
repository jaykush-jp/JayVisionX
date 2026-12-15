@extends('frontend.layouts.app')

@section('meta_title', $page->meta_title ?? 'JayVisionX — Digital Growth & Technology Company in Delhi NCR')
@section('meta_description', $page->meta_description ?? '')
@section('meta_keywords', $page->meta_keywords ?? '')

@section('head_extra')
<link rel="preload" as="image" href="{{ asset('images/hero-visual.svg') }}" fetchpriority="high">
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@type": "LocalBusiness",
  "name": "JayVisionX",
  "description": "Digital Growth & Technology Company in Delhi NCR",
  "url": "{{ url('/') }}",
  "telephone": "{{ \App\Models\Setting::get('site_phone') }}",
  "address": { "@@type": "PostalAddress", "addressLocality": "Delhi NCR", "addressCountry": "IN" },
  "openingHours": "Mo-Sa 09:00-19:00",
  "priceRange": "₹₹"
}
</script>
@endsection

@section('content')

<!-- ===== HERO SECTION ===== -->
<section class="hero-section">
    <div class="hero-bg-shapes">
        <div class="shape shape-1"></div>
        <div class="shape shape-2"></div>
        <div class="shape shape-3"></div>
    </div>
    <div class="container">
        <div class="hero-inner">
            <div class="hero-content" data-aos="fade-right" data-aos-duration="900">
                <div class="hero-badge">
                    <i class="fas fa-star"></i>
                    <span>Top Rated Digital Agency in Delhi NCR</span>
                </div>
                <h1 class="hero-title">
                    {{ \App\Models\Setting::get('hero_title', 'Grow Your Business with Website Development, SEO, Ads & Creative Digital Solutions') }}
                </h1>
                <p class="hero-subtitle">
                    {{ \App\Models\Setting::get('hero_subtitle', 'We deliver measurable results through powerful Digital Marketing, SEO, PPC, Social Media Marketing, and cutting-edge Website & App Development.') }}
                </p>
                @php
                    $heroStats = [
                        ['n' => \App\Models\Setting::get('hero_stat1_number', '40'), 's' => \App\Models\Setting::get('hero_stat1_suffix', '+'), 'l' => \App\Models\Setting::get('hero_stat1_label', 'Projects Done')],
                        ['n' => \App\Models\Setting::get('hero_stat2_number', '50'), 's' => \App\Models\Setting::get('hero_stat2_suffix', '+'), 'l' => \App\Models\Setting::get('hero_stat2_label', 'Happy Clients')],
                        ['n' => \App\Models\Setting::get('hero_stat3_number', '3'),  's' => \App\Models\Setting::get('hero_stat3_suffix', '+'), 'l' => \App\Models\Setting::get('hero_stat3_label', 'Years Experience')],
                    ];
                @endphp
                <div class="hero-stats">
                    @foreach($heroStats as $i => $st)
                    <div class="hero-stat">
                        <span class="stat-number" data-count="{{ (int) preg_replace('/[^0-9]/', '', $st['n']) }}">0</span><span>{{ $st['s'] }}</span>
                        <span class="stat-label">{{ $st['l'] }}</span>
                    </div>
                    @if(!$loop->last)<div class="hero-stat-divider"></div>@endif
                    @endforeach
                </div>
                <div class="hero-actions">
                    <a href="{{ \App\Models\Setting::get('hero_cta_link', '/contact') }}" class="btn btn-primary btn-lg">
                        {{ \App\Models\Setting::get('hero_cta_text', 'Get Free Consultation') }}
                        <i class="fas fa-arrow-right"></i>
                    </a>
                    <a href="{{ route('projects') }}" class="btn btn-outline-white btn-lg">
                        <i class="fas fa-play-circle"></i> View Our Work
                    </a>
                </div>
            </div>
            <div class="hero-visual" data-aos="fade-left" data-aos-duration="900" data-aos-delay="200">
                <div class="hero-card-group">
                    <div class="hero-card hero-card-1">
                        <i class="fas fa-chart-line"></i>
                        <div>
                            <strong>300%</strong>
                            <span>Traffic Growth</span>
                        </div>
                    </div>
                    <div class="hero-card hero-card-2">
                        <i class="fas fa-trophy"></i>
                        <div>
                            <strong>#1</strong>
                            <span>Google Rankings</span>
                        </div>
                    </div>
                    <div class="hero-card hero-card-3">
                        <i class="fas fa-users"></i>
                        <div>
                            <strong>5x</strong>
                            <span>Lead Generation</span>
                        </div>
                    </div>
                    <div class="hero-main-image">
                        <img src="{{ asset('images/hero-visual.svg') }}" alt="JayVisionX digital growth and technology company in Delhi NCR — SEO, Google Ads and web development" width="600" height="500" fetchpriority="high">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="hero-scroll-indicator">
        <span>Scroll Down</span>
        <i class="fas fa-chevron-down bounce"></i>
    </div>
</section>

<!-- ===== TRUSTED BY SECTION ===== -->
@php
    $tbEyebrow    = \App\Models\Setting::get('trusted_eyebrow', 'Businesses growing with JayVisionX');
    $tbHeading    = \App\Models\Setting::get('trusted_heading', 'Trusted by Growing Businesses');
    $tbSub        = \App\Models\Setting::get('trusted_subheading', 'From neighbourhood businesses to familiar brands, JayVisionX helps teams reach customers across India, the UAE, the UK, the USA and beyond.');
    $tbReviewShow = (bool) \App\Models\Setting::get('google_review_show', '1');
    $tbRating     = (float) \App\Models\Setting::get('google_review_rating', '4.8');
    $tbCount      = (int) \App\Models\Setting::get('google_review_count', '0');
    $tbReviewUrl  = \App\Models\Setting::get('google_review_url', '');
    // Duplicate the list so the slider loops smoothly even with only a few logos.
    $tbSlides = collect($brands);
    while ($tbSlides->isNotEmpty() && $tbSlides->count() < 10) { $tbSlides = $tbSlides->concat($brands); }
    // Highlight the last two words of the heading (underline + sparkle), like the design.
    $tbHeadClean = rtrim(trim((string) $tbHeading), '.');
    $tbWords     = preg_split('/\s+/', $tbHeadClean, -1, PREG_SPLIT_NO_EMPTY) ?: [];
    $tbHiWords   = array_splice($tbWords, max(0, count($tbWords) - 2));
    $tbHeadLead  = implode(' ', $tbWords);
    $tbHeadHi    = implode(' ', $tbHiWords);
@endphp
@if($brands->isNotEmpty() || $tbReviewShow)
<section class="trusted-section">
    <span class="trusted-wave trusted-wave-top" aria-hidden="true"></span>
    <div class="container">
        <div class="trusted-head" data-aos="fade-up">
            @if($tbEyebrow)
            <div class="trusted-eyebrow"><span class="te-line"></span><span>{{ $tbEyebrow }}</span><span class="te-line"></span></div>
            @endif
            @if($tbHeading)
            <h2 class="trusted-title">@if($tbHeadLead){{ $tbHeadLead }} @endif<span class="tt-hi">{{ $tbHeadHi }}<svg class="tt-underline" viewBox="0 0 200 18" preserveAspectRatio="none" aria-hidden="true"><path d="M4 10C60 3 140 3 196 8" fill="none" stroke="currentColor" stroke-width="4.5" stroke-linecap="round"/><path d="M14 16C72 11 150 11 188 14" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" opacity=".55"/></svg><svg class="tt-spark" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 1.5l1.7 5.3a3 3 0 0 0 1.9 1.9l5.3 1.7-5.3 1.7a3 3 0 0 0-1.9 1.9L12 19.3l-1.7-5.3a3 3 0 0 0-1.9-1.9L3.1 10.4l5.3-1.7a3 3 0 0 0 1.9-1.9z" fill="currentColor"/></svg></span></h2>
            @endif
            @if($tbSub)<p class="trusted-sub">{{ $tbSub }}</p>@endif
        </div>

        @if($tbReviewShow)
        <div class="google-review-wrap" data-aos="zoom-in" data-aos-delay="100">
            <svg class="laurel laurel-l" viewBox="0 0 64 120" aria-hidden="true">
                <g fill="#3f7fc4">
                    <path d="M0 0C5 -4 5 -13 0 -17C-5 -13 -5 -4 0 0Z" transform="translate(43 102) rotate(-60)"/>
                    <path d="M0 0C5 -4 5 -13 0 -17C-5 -13 -5 -4 0 0Z" transform="translate(43 102) rotate(26)"/>
                    <path d="M0 0C5 -4 5 -13 0 -17C-5 -13 -5 -4 0 0Z" transform="translate(34 88) rotate(-48)"/>
                    <path d="M0 0C5 -4 5 -13 0 -17C-5 -13 -5 -4 0 0Z" transform="translate(34 88) rotate(40)"/>
                    <path d="M0 0C5 -4 5 -13 0 -17C-5 -13 -5 -4 0 0Z" transform="translate(28 72) rotate(-34)"/>
                    <path d="M0 0C5 -4 5 -13 0 -17C-5 -13 -5 -4 0 0Z" transform="translate(28 72) rotate(54)"/>
                    <path d="M0 0C5 -4 5 -13 0 -17C-5 -13 -5 -4 0 0Z" transform="translate(26 56) rotate(-20)"/>
                    <path d="M0 0C5 -4 5 -13 0 -17C-5 -13 -5 -4 0 0Z" transform="translate(26 56) rotate(68)"/>
                    <path d="M0 0C5 -4 5 -13 0 -17C-5 -13 -5 -4 0 0Z" transform="translate(29 40) rotate(-6)"/>
                    <path d="M0 0C5 -4 5 -13 0 -17C-5 -13 -5 -4 0 0Z" transform="translate(29 40) rotate(82)"/>
                    <path d="M0 0C5 -4 5 -13 0 -17C-5 -13 -5 -4 0 0Z" transform="translate(35 25) rotate(10)"/>
                    <path d="M0 0C5 -4 5 -13 0 -17C-5 -13 -5 -4 0 0Z" transform="translate(35 25) rotate(98)"/>
                </g>
                <path d="M46 113C30 95 24 54 36 11" fill="none" stroke="#3f7fc4" stroke-width="2" stroke-linecap="round"/>
            </svg>
            <a class="google-review-pill" @if($tbReviewUrl) href="{{ $tbReviewUrl }}" target="_blank" rel="noopener" @else href="javascript:void(0)" @endif>
                <span class="grp-brand">
                    <svg class="gr-g" viewBox="0 0 48 48" width="30" height="30" aria-hidden="true"><path fill="#4285F4" d="M45.12 24.5c0-1.56-.14-3.06-.4-4.5H24v8.51h11.84c-.51 2.75-2.06 5.08-4.39 6.64v5.52h7.11c4.16-3.83 6.56-9.47 6.56-16.17z"/><path fill="#34A853" d="M24 46c5.94 0 10.92-1.97 14.56-5.33l-7.11-5.52c-1.97 1.32-4.49 2.1-7.45 2.1-5.73 0-10.58-3.87-12.31-9.07H4.34v5.7C7.96 41.07 15.4 46 24 46z"/><path fill="#FBBC05" d="M11.69 28.18A13.22 13.22 0 0 1 11 24c0-1.45.25-2.86.69-4.18v-5.7H4.34A21.98 21.98 0 0 0 2 24c0 3.55.85 6.91 2.34 9.88l7.35-5.7z"/><path fill="#EA4335" d="M24 10.75c3.23 0 6.13 1.11 8.41 3.29l6.31-6.31C34.91 4.18 29.93 2 24 2 15.4 2 7.96 6.93 4.34 14.12l7.35 5.7c1.73-5.2 6.58-9.07 12.31-9.07z"/></svg>
                    <b>Google<span>Reviews</span></b>
                </span>
                <span class="grp-sep"></span>
                <span class="grp-score"><strong>{{ rtrim(rtrim(number_format($tbRating, 1), '0'), '.') }}</strong><span>/5</span></span>
                <span class="grp-stars">
                    @for($i=1;$i<=5;$i++)<i class="fas fa-star {{ $i <= round($tbRating) ? 'on' : '' }}"></i>@endfor
                </span>
                @if($tbCount > 0)<span class="grp-count">{{ number_format($tbCount) }} reviews</span>@endif
            </a>
            <svg class="laurel laurel-r" viewBox="0 0 64 120" aria-hidden="true">
                <g fill="#3f7fc4">
                    <path d="M0 0C5 -4 5 -13 0 -17C-5 -13 -5 -4 0 0Z" transform="translate(43 102) rotate(-60)"/>
                    <path d="M0 0C5 -4 5 -13 0 -17C-5 -13 -5 -4 0 0Z" transform="translate(43 102) rotate(26)"/>
                    <path d="M0 0C5 -4 5 -13 0 -17C-5 -13 -5 -4 0 0Z" transform="translate(34 88) rotate(-48)"/>
                    <path d="M0 0C5 -4 5 -13 0 -17C-5 -13 -5 -4 0 0Z" transform="translate(34 88) rotate(40)"/>
                    <path d="M0 0C5 -4 5 -13 0 -17C-5 -13 -5 -4 0 0Z" transform="translate(28 72) rotate(-34)"/>
                    <path d="M0 0C5 -4 5 -13 0 -17C-5 -13 -5 -4 0 0Z" transform="translate(28 72) rotate(54)"/>
                    <path d="M0 0C5 -4 5 -13 0 -17C-5 -13 -5 -4 0 0Z" transform="translate(26 56) rotate(-20)"/>
                    <path d="M0 0C5 -4 5 -13 0 -17C-5 -13 -5 -4 0 0Z" transform="translate(26 56) rotate(68)"/>
                    <path d="M0 0C5 -4 5 -13 0 -17C-5 -13 -5 -4 0 0Z" transform="translate(29 40) rotate(-6)"/>
                    <path d="M0 0C5 -4 5 -13 0 -17C-5 -13 -5 -4 0 0Z" transform="translate(29 40) rotate(82)"/>
                    <path d="M0 0C5 -4 5 -13 0 -17C-5 -13 -5 -4 0 0Z" transform="translate(35 25) rotate(10)"/>
                    <path d="M0 0C5 -4 5 -13 0 -17C-5 -13 -5 -4 0 0Z" transform="translate(35 25) rotate(98)"/>
                </g>
                <path d="M46 113C30 95 24 54 36 11" fill="none" stroke="#3f7fc4" stroke-width="2" stroke-linecap="round"/>
            </svg>
        </div>
        @endif

        @if($brands->isNotEmpty())
        <div class="brand-slider-panel" data-aos="fade-up" data-aos-delay="150">
            <div class="swiper brand-swiper">
                <div class="swiper-wrapper">
                    @foreach($tbSlides as $brand)
                    @php $brandLogo = $brand->logo_url; @endphp
                    <div class="swiper-slide brand-slide {{ $brandLogo ? '' : 'is-text' }}">
                        @php
                            $inner = $brandLogo
                                ? '<span class="brand-logo"><img src="'.e($brandLogo).'" alt="'.e($brand->name).'" loading="lazy"></span><span class="brand-name">'.e($brand->name).'</span>'
                                : '<span class="brand-name">'.e($brand->name).'</span>';
                        @endphp
                        @if($brand->website_url)
                            <a class="brand-cell" href="{{ $brand->website_url }}" target="_blank" rel="noopener" title="{{ $brand->name }}">{!! $inner !!}</a>
                        @else
                            <div class="brand-cell">{!! $inner !!}</div>
                        @endif
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif
    </div>
</section>
@endif

<!-- ===== SERVICES SECTION ===== -->
<section class="section services-section" id="services">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <span class="section-badge">What We Do</span>
            <h2 class="section-title">Complete Digital Solutions <br>For Your Business Growth</h2>
            <p class="section-subtitle">From SEO to App Development, we provide end-to-end digital services that help your business generate leads, increase revenue, and dominate your market.</p>
        </div>
        <div class="services-grid" data-aos="fade-up" data-aos-delay="100">
            @foreach($services as $service)
            <div class="service-card" data-aos="fade-up" data-aos-delay="{{ $loop->index * 50 }}">
                @if($service->image)
                <div class="service-card-media">
                    <img src="{{ $service->image_url }}" alt="{{ $service->title }}" loading="lazy">
                </div>
                @else
                <div class="service-card-icon">
                    <i class="fas {{ $service->icon ?? 'fa-star' }}"></i>
                </div>
                @endif
                <h3 class="service-card-title">{{ $service->title }}</h3>
                <p class="service-card-desc">{{ $service->short_description }}</p>
                <a href="{{ route('services.show', $service->slug) }}" class="service-card-link">
                    Learn More <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            @endforeach
        </div>
        <div class="section-cta" data-aos="fade-up">
            <a href="{{ route('services') }}" class="btn btn-primary">View All Services <i class="fas fa-arrow-right"></i></a>
        </div>
    </div>
</section>

<!-- ===== ABOUT PREVIEW ===== -->
<section class="section about-preview-section">
    <div class="container">
        <div class="about-preview-grid">
            <div class="about-preview-image" data-aos="fade-right">
                <div class="about-image-wrapper">
                    <img src="{{ asset('images/about-preview.png') }}" alt="JayVisionX team — digital marketing and website development agency in Delhi NCR" loading="lazy" width="560" height="620">
                    <div class="about-exp-badge">
                        <strong>3+</strong>
                        <span>Years of Excellence</span>
                    </div>
                </div>
            </div>
            <div class="about-preview-content" data-aos="fade-left" data-aos-delay="150">
                <span class="section-badge">About JayVisionX</span>
                <h2>Delhi NCR's Most Trusted Digital Marketing & IT Company</h2>
                <p>JayVisionX is a full-service Digital Growth & Technology Company based in Delhi NCR. We combine creativity, technology, and data-driven strategies to deliver measurable business results for our clients.</p>
                <p>Our expert team of digital marketers, developers, designers, and content creators work together to help businesses of all sizes grow online — from startups to established enterprises.</p>
                <div class="about-features-list">
                    <div class="about-feature-item"><i class="fas fa-check-circle"></i> 40+ Successful Projects Delivered</div>
                    <div class="about-feature-item"><i class="fas fa-check-circle"></i> 50+ Happy Clients Across India</div>
                    <div class="about-feature-item"><i class="fas fa-check-circle"></i> Dedicated Team of 3+ Experts</div>
                    <div class="about-feature-item"><i class="fas fa-check-circle"></i> 100% Transparent Reporting</div>
                </div>
                <a href="{{ route('about') }}" class="btn btn-primary mt-4">Know More About Us <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>
    </div>
</section>

<!-- ===== TECH STACK ===== -->
<section class="section tech-section" id="technologies">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <span class="section-badge">Technologies</span>
            <h2 class="section-title">Technologies We Use</h2>
            <p class="section-subtitle">We work with the latest and most powerful technologies to build robust, scalable, and high-performance digital solutions.</p>
        </div>
        <div class="tech-grid" data-aos="fade-up" data-aos-delay="100">
            @foreach($technologies as $tech)
            <div class="tech-item" data-aos="zoom-in" data-aos-delay="{{ $loop->index * 40 }}">
                <div class="tech-icon" style="color: {{ $tech['color'] ?? '#1E5EFF' }}">
                    @if(!empty($tech['image']))
                    <img src="{{ asset('storage/'.$tech['image']) }}" alt="{{ $tech['name'] ?? '' }}" width="48" height="48" loading="lazy" decoding="async" style="width:48px;height:48px;object-fit:contain">
                    @else
                    <i class="{{ $tech['icon'] ?? 'fas fa-code' }}"></i>
                    @endif
                </div>
                <span class="tech-name">{{ $tech['name'] ?? '' }}</span>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- ===== PROJECTS / PORTFOLIO ===== -->
@if($projects->count() > 0)
<section class="section projects-section">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <span class="section-badge">Portfolio</span>
            <h2 class="section-title">Our Recent Projects</h2>
            <p class="section-subtitle">Take a look at some of our recent work. We've helped businesses across various industries build a strong digital presence.</p>
        </div>
        <div class="projects-grid" data-aos="fade-up" data-aos-delay="100">
            @foreach($projects as $project)
            <div class="project-card">
                <div class="project-card-image">
                    <img src="{{ $project->thumbnail_url }}" alt="{{ $project->title }}" loading="lazy">
                    <div class="project-overlay">
                        <span class="project-category">{{ $project->category }}</span>
                        <a href="{{ route('projects.show', $project->slug) }}" class="project-view-btn">
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
                <div class="project-card-body">
                    <h3>{{ $project->title }}</h3>
                    <p>{{ Str::limit($project->short_description, 100) }}</p>
                </div>
            </div>
            @endforeach
        </div>
        <div class="section-cta" data-aos="fade-up">
            <a href="{{ route('projects') }}" class="btn btn-primary">View All Projects <i class="fas fa-arrow-right"></i></a>
        </div>
    </div>
</section>
@endif

<!-- ===== WHY CHOOSE US ===== -->
<section class="section why-section">
    <div class="container">
        <div class="why-grid">
            <div class="why-content" data-aos="fade-right">
                <span class="section-badge">Why JayVisionX</span>
                <h2>Why Businesses Choose Us Over Other Agencies</h2>
                <p>We don't just promise results — we deliver them. Our data-driven approach, transparent communication, and dedicated team make us the top choice for businesses in Delhi NCR and beyond.</p>
                <a href="{{ route('contact') }}" class="btn btn-primary mt-3">Start Your Project <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="why-features" data-aos="fade-left" data-aos-delay="150">
                @php
                $whyItems = [
                    ['icon'=>'fa-chart-bar','title'=>'Data-Driven Results','desc'=>'Every decision we make is backed by data, analytics, and proven strategies that deliver measurable ROI for your business.'],
                    ['icon'=>'fa-users','title'=>'Expert Team','desc'=>'Our team of 25+ specialists in SEO, ads, development, and design brings deep expertise to every project.'],
                    ['icon'=>'fa-clock','title'=>'On-Time Delivery','desc'=>'We respect your time. Every project is delivered on schedule with complete transparency throughout the process.'],
                    ['icon'=>'fa-headset','title'=>'Dedicated Support','desc'=>'Get dedicated account manager, regular reports, and 24/7 support to ensure your campaigns are always optimized.'],
                    ['icon'=>'fa-rupee-sign','title'=>'Affordable Packages','desc'=>'Premium quality services at competitive prices. We offer flexible packages for businesses of all sizes and budgets.'],
                    ['icon'=>'fa-shield-alt','title'=>'Transparent Reporting','desc'=>'Full access to campaign dashboards with weekly and monthly reports showing exactly what we\'re doing and the results achieved.'],
                ];
                @endphp
                @foreach($whyItems as $item)
                <div class="why-item" data-aos="fade-up" data-aos-delay="{{ $loop->index * 60 }}">
                    <div class="why-icon"><i class="fas {{ $item['icon'] }}"></i></div>
                    <div class="why-text">
                        <h4>{{ $item['title'] }}</h4>
                        <p>{{ $item['desc'] }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

<!-- ===== RESULTS / NUMBERS ===== -->
<section class="section results-section">
    <div class="results-bg-overlay"></div>
    <div class="container">
        @php
            $resultsEyebrow = \App\Models\Setting::get('results_eyebrow', 'Our Results');
            $resultsHeading = \App\Models\Setting::get('results_heading', 'Digital Marketing Results That Speak For Themselves');
            $resultStats = [
                ['n' => \App\Models\Setting::get('results_stat1_number', '300'), 's' => \App\Models\Setting::get('results_stat1_suffix', '%'), 'l' => \App\Models\Setting::get('results_stat1_label', 'Average Traffic Growth'),   'i' => \App\Models\Setting::get('results_stat1_icon', 'fa-chart-line')],
                ['n' => \App\Models\Setting::get('results_stat2_number', '5'),   's' => \App\Models\Setting::get('results_stat2_suffix', 'x'), 'l' => \App\Models\Setting::get('results_stat2_label', 'ROI on Ad Campaigns'),      'i' => \App\Models\Setting::get('results_stat2_icon', 'fa-bullseye')],
                ['n' => \App\Models\Setting::get('results_stat3_number', '98'),  's' => \App\Models\Setting::get('results_stat3_suffix', '%'), 'l' => \App\Models\Setting::get('results_stat3_label', 'Client Satisfaction Rate'), 'i' => \App\Models\Setting::get('results_stat3_icon', 'fa-star')],
                ['n' => \App\Models\Setting::get('results_stat4_number', '40'),  's' => \App\Models\Setting::get('results_stat4_suffix', '+'), 'l' => \App\Models\Setting::get('results_stat4_label', 'Projects Delivered'),       'i' => \App\Models\Setting::get('results_stat4_icon', 'fa-trophy')],
            ];
        @endphp
        <div class="section-header light" data-aos="fade-up">
            <span class="section-badge light">{{ $resultsEyebrow }}</span>
            <h2 class="section-title">{{ $resultsHeading }}</h2>
        </div>
        <div class="results-grid" data-aos="fade-up" data-aos-delay="100">
            @foreach($resultStats as $i => $st)
            <div class="result-item" data-aos="zoom-in" data-aos-delay="{{ $i * 100 }}">
                <div class="result-icon"><i class="fas {{ $st['i'] }}"></i></div>
                <div class="result-number"><span class="count-num" data-count="{{ (int) preg_replace('/[^0-9]/', '', $st['n']) }}">0</span>{{ $st['s'] }}</div>
                <div class="result-label">{{ $st['l'] }}</div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- ===== PROCESS SECTION ===== -->
<section class="section process-section">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <span class="section-badge">Our Process</span>
            <h2 class="section-title">How We Build Your Digital Success</h2>
            <p class="section-subtitle">A proven, structured approach that ensures every project is delivered with quality, on time and on budget.</p>
        </div>
        <div class="process-steps" data-aos="fade-up" data-aos-delay="100">
            @php
            $steps = [
                ['num'=>'01','icon'=>'fa-comments','title'=>'Discovery & Consultation','desc'=>'We start by understanding your business goals, target audience, competition, and current digital presence through a detailed consultation.'],
                ['num'=>'02','icon'=>'fa-pencil-ruler','title'=>'Strategy & Planning','desc'=>'Our team creates a customized digital strategy and project plan with clear timelines, deliverables, and KPIs tailored to your goals.'],
                ['num'=>'03','icon'=>'fa-code','title'=>'Design & Development','desc'=>'Our designers and developers bring your vision to life with stunning designs and clean, scalable code that performs flawlessly.'],
                ['num'=>'04','icon'=>'fa-rocket','title'=>'Launch & Optimization','desc'=>'After rigorous testing, we launch your project and continuously monitor, analyze, and optimize for maximum performance and ROI.'],
            ];
            @endphp
            @foreach($steps as $step)
            <div class="process-step" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                <div class="process-step-num">{{ $step['num'] }}</div>
                <div class="process-step-icon"><i class="fas {{ $step['icon'] }}"></i></div>
                <h3>{{ $step['title'] }}</h3>
                <p>{{ $step['desc'] }}</p>
                @if(!$loop->last)<div class="process-arrow"><i class="fas fa-arrow-right"></i></div>@endif
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- ===== TESTIMONIALS ===== -->
@if($testimonials->count() > 0)
<section class="section testimonials-section">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <span class="section-badge">Testimonials</span>
            <h2 class="section-title">What Our Clients Say About Us</h2>
            <p class="section-subtitle">Don't just take our word for it. Here's what our happy clients say about working with JayVisionX.</p>
        </div>
        <div class="swiper testimonials-swiper" data-aos="fade-up" data-aos-delay="100">
            <div class="swiper-wrapper">
                @foreach($testimonials as $t)
                <div class="swiper-slide">
                    <div class="testimonial-card">
                        <div class="testimonial-rating">
                            @for($i=1;$i<=5;$i++)
                            <i class="fas fa-star {{ $i <= $t->rating ? 'active' : '' }}"></i>
                            @endfor
                        </div>
                        <div class="testimonial-quote"><i class="fas fa-quote-left"></i></div>
                        <p class="testimonial-text">{{ $t->review }}</p>
                        <div class="testimonial-author">
                            @if($t->photo)
                            <img src="{{ asset('storage/'.$t->photo) }}" alt="{{ $t->client_name }}" loading="lazy">
                            @else
                            <div class="testimonial-avatar">{{ strtoupper(substr($t->client_name,0,1)) }}</div>
                            @endif
                            <div class="testimonial-info">
                                <strong>{{ $t->client_name }}</strong>
                                <span>{{ $t->designation }}{{ $t->company ? ', '.$t->company : '' }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="swiper-pagination"></div>
            <div class="swiper-button-prev"></div>
            <div class="swiper-button-next"></div>
        </div>
    </div>
</section>
@endif

<!-- ===== BLOGS ===== -->
@if($blogs->count() > 0)
<section class="section blogs-section">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <span class="section-badge">Blog & Insights</span>
            <h2 class="section-title">Latest Digital Marketing Insights</h2>
            <p class="section-subtitle">Stay ahead with our latest tips, strategies, and insights on digital marketing, SEO, web development, and business growth.</p>
        </div>
        <div class="blogs-grid" data-aos="fade-up" data-aos-delay="100">
            @foreach($blogs as $blog)
            <article class="blog-card" data-aos="fade-up" data-aos-delay="{{ $loop->index * 80 }}">
                <div class="blog-card-image">
                    <a href="{{ route('blog.show', $blog->slug) }}">
                        <img src="{{ $blog->thumbnail_url }}" alt="{{ $blog->title }}" loading="lazy">
                    </a>
                    @if($blog->category)
                    <span class="blog-category">{{ $blog->category }}</span>
                    @endif
                </div>
                <div class="blog-card-body">
                    <div class="blog-meta">
                        <span><i class="fas fa-user"></i> {{ $blog->author }}</span>
                        <span><i class="fas fa-calendar"></i> {{ $blog->created_at->format('M d, Y') }}</span>
                    </div>
                    <h3><a href="{{ route('blog.show', $blog->slug) }}">{{ $blog->title }}</a></h3>
                    <p>{{ Str::limit($blog->excerpt, 120) }}</p>
                    <a href="{{ route('blog.show', $blog->slug) }}" class="blog-read-more">Read More <i class="fas fa-arrow-right"></i></a>
                </div>
            </article>
            @endforeach
        </div>
        <div class="section-cta" data-aos="fade-up">
            <a href="{{ route('blog') }}" class="btn btn-primary">View All Posts <i class="fas fa-arrow-right"></i></a>
        </div>
    </div>
</section>
@endif

<!-- ===== FAQs ===== -->
@if($faqs->count() > 0)
<section class="section faqs-section">
    <div class="container">
        <div class="faqs-grid">
            <div class="faqs-header" data-aos="fade-right">
                <span class="section-badge">FAQs</span>
                <h2>Frequently Asked Questions</h2>
                <p>Got questions? We've got answers. If you don't find what you're looking for, feel free to contact us directly.</p>
                <a href="{{ route('contact') }}" class="btn btn-primary mt-3">Ask Us Anything <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="faqs-list" data-aos="fade-left" data-aos-delay="150">
                <script type="application/ld+json">
                {
                  "@@context": "https://schema.org",
                  "@@type": "FAQPage",
                  "mainEntity": [
                    @foreach($faqs as $faq)
                    {
                      "@@type": "Question",
                      "name": "{{ addslashes($faq->question) }}",
                      "acceptedAnswer": { "@@type": "Answer", "text": "{{ addslashes($faq->answer) }}" }
                    }{{ !$loop->last ? ',' : '' }}
                    @endforeach
                  ]
                }
                </script>
                @foreach($faqs as $faq)
                <div class="faq-item" data-aos="fade-up" data-aos-delay="{{ $loop->index * 50 }}">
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
    </div>
</section>
@endif

<!-- ===== CTA SECTION ===== -->
<section class="section cta-section">
    <div class="cta-bg-overlay"></div>
    <div class="container">
        <div class="cta-inner" data-aos="zoom-in">
            <div class="cta-content">
                <h2>Ready to Grow Your Business Online?</h2>
                <p>Let's discuss your project and create a customized digital strategy that delivers real results. Get a FREE consultation with our experts today.</p>
                <div class="cta-actions">
                    <a href="{{ route('contact') }}" class="btn btn-white btn-lg">Get Free Consultation <i class="fas fa-arrow-right"></i></a>
                    <a href="tel:{{ \App\Models\Setting::get('site_phone') }}" class="btn btn-outline-white btn-lg">
                        <i class="fas fa-phone"></i> {{ \App\Models\Setting::get('site_phone', '+91-9999999999') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection

@section('scripts')
<script>
// Testimonials Swiper
new Swiper('.testimonials-swiper', {
    loop: true,
    slidesPerView: 1,
    spaceBetween: 30,
    autoplay: { delay: 5000, disableOnInteraction: false },
    pagination: { el: '.swiper-pagination', clickable: true },
    navigation: { nextEl: '.swiper-button-next', prevEl: '.swiper-button-prev' },
    breakpoints: {
        768: { slidesPerView: 2 },
        1024: { slidesPerView: 3 }
    }
});

// Trusted-brands logo slider — continuous marquee style
if (document.querySelector('.brand-swiper')) {
    new Swiper('.brand-swiper', {
        slidesPerView: 'auto',
        spaceBetween: 56,
        loop: true,
        loopAdditionalSlides: 6,
        allowTouchMove: true,
        speed: 4500,
        autoplay: { delay: 0, disableOnInteraction: false, pauseOnMouseEnter: true },
        freeMode: { enabled: true, momentum: false }
    });
}
</script>
@endsection
