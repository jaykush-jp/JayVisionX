<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Google Tag Manager -->
    @if (\App\Models\Setting::get('google_tag_manager'))
        <script>
            (function (w, d, s, l, i) {
                w[l] = w[l] || []; w[l].push({ 'gtm.start': new Date().getTime(), event: 'gtm.js' });
                var f = d.getElementsByTagName(s)[0], j = d.createElement(s), dl = l != 'dataLayer' ? '&l=' + l : '';
                j.async = true; j.src = 'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
                f.parentNode.insertBefore(j, f);
            })(window, document, 'script', 'dataLayer', '{{ \App\Models\Setting::get('google_tag_manager') }}');
        </script>
    @endif
    <!-- End Google Tag Manager -->

    <!-- Meta Pixel -->
    @if (\App\Models\Setting::get('meta_pixel_id'))
        <script>
            !function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?
            n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;
            n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;
            t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,document,'script',
            'https://connect.facebook.net/en_US/fbevents.js');
            fbq('init', '{{ \App\Models\Setting::get('meta_pixel_id') }}');
            fbq('track', 'PageView');
        </script>
        <noscript><img height="1" width="1" style="display:none" alt=""
            src="https://www.facebook.com/tr?id={{ \App\Models\Setting::get('meta_pixel_id') }}&ev=PageView&noscript=1"/></noscript>
    @endif
    <!-- End Meta Pixel -->

    <link rel="icon" href="{{ asset('images/favicon/favicon.ico') }}?v=10">

    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('images/favicon/favicon-16x16.png') }}?v=10">

    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/favicon/favicon-32x32.png') }}?v=10">

    <link rel="icon" type="image/png" sizes="512x512" href="{{ asset('images/favicon/favicon-512.png') }}?v=10">

    <!-- SEO Meta Tags (per-page admin override → view section → global default) -->
    @php
        $seo = \App\Models\PageSeo::resolveForCurrent();
        $seoViewTitle = trim(View::yieldContent('meta_title'));
        $seoViewDesc  = trim(View::yieldContent('meta_description'));
        $seoViewOgImg = trim(View::yieldContent('og_image'));

        $ogImageDefault = \App\Models\Setting::get('site_logo')
            ? asset('storage/' . \App\Models\Setting::get('site_logo'))
            : asset('images/logo.png');

        $seoTitle     = ($seo && $seo->meta_title) ? $seo->meta_title : ($seoViewTitle ?: \App\Models\Setting::get('meta_title', 'JayVisionX — Digital Growth & Technology Company'));
        $seoDesc      = ($seo && $seo->meta_description) ? $seo->meta_description : ($seoViewDesc ?: \App\Models\Setting::get('meta_description', 'JayVisionX is a top Digital Growth & Technology Company in Delhi NCR offering SEO, Google Ads, Meta Ads, Social Media Marketing, Website Development, App Development & more.'));
        $seoKeywords  = trim(View::yieldContent('meta_keywords')) ?: \App\Models\Setting::get('meta_keywords', 'Digital Growth & Technology Company Delhi NCR, Website Development, SEO Services');
        $seoCanonical = ($seo && $seo->canonical_url) ? $seo->canonical_url : url()->current();
        $seoRobots    = $seo ? $seo->robotsContent() : 'index, follow';
        $seoOgTitle   = ($seo && $seo->og_title) ? $seo->og_title : $seoTitle;
        $seoOgDesc    = ($seo && $seo->og_description) ? $seo->og_description : $seoDesc;
        $seoOgImage   = ($seo && $seo->og_image) ? $seo->og_image : ($seoViewOgImg ?: $ogImageDefault);
        $seoTwitter   = ($seo && $seo->twitter_card) ? $seo->twitter_card : 'summary_large_image';

        // Decode any pre-stored entities so the Blade {{ }} below escapes exactly
        // once (prevents &amp; → &amp;amp; double-encoding from legacy values).
        $seoTitle    = html_entity_decode((string) $seoTitle, ENT_QUOTES, 'UTF-8');
        $seoDesc     = html_entity_decode((string) $seoDesc, ENT_QUOTES, 'UTF-8');
        $seoKeywords = html_entity_decode((string) $seoKeywords, ENT_QUOTES, 'UTF-8');
        $seoOgTitle  = html_entity_decode((string) $seoOgTitle, ENT_QUOTES, 'UTF-8');
        $seoOgDesc   = html_entity_decode((string) $seoOgDesc, ENT_QUOTES, 'UTF-8');
    @endphp
    <title>{{ $seoTitle }}</title>
    <meta name="description" content="{{ $seoDesc }}">
    <meta name="keywords" content="{{ $seoKeywords }}">
    <meta name="robots" content="{{ $seoRobots }}">
    <link rel="canonical" href="{{ $seoCanonical }}">

    <!-- Open Graph -->
    <meta property="og:title" content="{{ $seoOgTitle }}">
    <meta property="og:description" content="{{ $seoOgDesc }}">
    <meta property="og:image" content="{{ $seoOgImage }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="JayVisionX">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="{{ $seoTwitter }}">
    <meta name="twitter:title" content="{{ $seoOgTitle }}">
    <meta name="twitter:description" content="{{ $seoOgDesc }}">
    <meta name="twitter:image" content="{{ $seoOgImage }}">

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon"
        href="{{ \App\Models\Setting::get('site_favicon') ? asset('storage/' . \App\Models\Setting::get('site_favicon')) : asset('images/favicon.ico') }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400&display=swap"
        rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- AOS Animation -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css">

    <!-- Swiper -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ @filemtime(public_path('css/style.css')) ?: 1 }}">

    @yield('head_extra')

    <!-- Schema Markup -->
    <script type="application/ld+json">
    {
        "@@context": "https://schema.org",
        "@@type": "Organization",
        "name": "JayVisionX",
        "url": "{{ url('/') }}",
        "logo": "{{ \App\Models\Setting::get('site_logo') ? asset('storage/'.\App\Models\Setting::get('site_logo')) : asset('images/logo.png') }}",
        "description": "{{ \App\Models\Setting::get('site_description') }}",
        "address": {
            "@@type": "PostalAddress",
            "addressLocality": "Delhi NCR",
            "addressCountry": "IN"
        },
        "contactPoint": {
            "@@type": "ContactPoint",
            "telephone": "{{ \App\Models\Setting::get('site_phone') }}",
            "contactType": "customer service"
        },
        "sameAs": [
            "{{ \App\Models\Setting::get('facebook_url') }}",
            "{{ \App\Models\Setting::get('instagram_url') }}",
            "{{ \App\Models\Setting::get('linkedin_url') }}"
        ]
    }
    </script>

    @if ($seo && $seo->structured_data)
    <!-- Page-specific structured data -->
    <script type="application/ld+json">{!! $seo->structured_data !!}</script>
    @endif
</head>

<body data-jvx-view="@yield('jvx_view')" data-jvx-ref="@yield('jvx_ref')">

    <!-- Preloader -->
    <div id="jvx-preloader" class="jvx-preloader" aria-hidden="true">
        <div class="jvx-preloader-inner">
            <img src="{{ \App\Models\Setting::get('site_logo') ? asset('storage/' . \App\Models\Setting::get('site_logo')) : asset('images/logo.png') }}" alt="{{ \App\Models\Setting::get('site_name', 'JayVisionX') }}" class="jvx-preloader-logo">
            <span class="jvx-preloader-bar"><span></span></span>
        </div>
    </div>

    <!-- Google Tag Manager (noscript) -->
    @if (\App\Models\Setting::get('google_tag_manager'))
        <noscript><iframe src="https://www.googletagmanager.com/ns.html?id={{ \App\Models\Setting::get('google_tag_manager') }}"
                height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    @endif
    <!-- End Google Tag Manager (noscript) -->

    <!-- Top Bar -->
    <div class="topbar">
        <div class="container">
            <div class="topbar-inner">
                <div class="topbar-left">
                    <a href="mailto:{{ \App\Models\Setting::get('site_email', 'info@jayvisionx.com') }}">
                        <i class="fas fa-envelope"></i>
                        {{ \App\Models\Setting::get('site_email', 'info@jayvisionx.com') }}
                    </a>
                    <a href="tel:{{ \App\Models\Setting::get('site_phone', '+91-9999999999') }}">
                        <i class="fas fa-phone"></i> {{ \App\Models\Setting::get('site_phone', '+91-9999999999') }}
                    </a>
                </div>
                <div class="topbar-right">
                    @if (\App\Models\Setting::get('facebook_url'))
                        <a href="{{ \App\Models\Setting::get('facebook_url') }}" target="_blank" rel="noopener"><i
                                class="fab fa-facebook-f"></i></a>
                    @endif
                    @if (\App\Models\Setting::get('instagram_url'))
                        <a href="{{ \App\Models\Setting::get('instagram_url') }}" target="_blank" rel="noopener"><i
                                class="fab fa-instagram"></i></a>
                    @endif
                    @if (\App\Models\Setting::get('linkedin_url'))
                        <a href="{{ \App\Models\Setting::get('linkedin_url') }}" target="_blank" rel="noopener"><i
                                class="fab fa-linkedin-in"></i></a>
                    @endif
                    @if (\App\Models\Setting::get('twitter_url'))
                        <a href="{{ \App\Models\Setting::get('twitter_url') }}" target="_blank" rel="noopener"><i
                                class="fab fa-x-twitter"></i></a>
                    @endif
                    @if (\App\Models\Setting::get('youtube_url'))
                        <a href="{{ \App\Models\Setting::get('youtube_url') }}" target="_blank" rel="noopener"><i
                                class="fab fa-youtube"></i></a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Header -->
    <header class="site-header" id="site-header">
        <div class="container">
            <nav class="navbar">
                <!-- Logo -->
                <a href="{{ route('home') }}" class="navbar-brand">
                    @if (\App\Models\Setting::get('site_logo'))
                        <img src="{{ asset('storage/' . \App\Models\Setting::get('site_logo')) }}"
                            alt="JayVisionX — Digital Growth & Technology Company in Delhi NCR" class="logo-img">
                    @else
                        <img src="{{ asset('images/logo.png') }}"
                            alt="JayVisionX — Digital Growth & Technology Company in Delhi NCR" class="logo-img">
                    @endif
                </a>

                <!-- Nav Links -->
                <ul class="navbar-nav" id="navbarNav">
                    <li class="nav-item {{ request()->routeIs('home') ? 'active' : '' }}">
                        <a href="{{ route('home') }}" class="nav-link">Home</a>
                    </li>
                    <li class="nav-item {{ request()->routeIs('about') ? 'active' : '' }}">
                        <a href="{{ route('about') }}" class="nav-link">About</a>
                    </li>
                    <li class="nav-item has-dropdown {{ request()->routeIs('services*') ? 'active' : '' }}">
                        <a href="{{ route('services') }}" class="nav-link">
                            Services <i class="fas fa-chevron-down dropdown-arrow"></i>
                        </a>
                        <div class="mega-dropdown">
                            <div class="mega-dropdown-inner">
                                <div class="mega-dropdown-header">
                                    <h3>Our Services</h3>
                                    <p>End-to-end digital solutions for your business growth</p>
                                </div>
                                <div class="mega-dropdown-grid">
                                    @php $navServices = \App\Models\Service::active()->take(16)->get(); @endphp
                                    @foreach ($navServices as $s)
                                        <a href="{{ route('services.show', $s->slug) }}" class="mega-item">
                                            <span class="mega-icon"><i
                                                    class="fas {{ $s->icon ?? 'fa-star' }}"></i></span>
                                            <span class="mega-text">{{ $s->title }}</span>
                                            <i class="fas fa-arrow-right mega-arrow"></i>
                                        </a>
                                    @endforeach
                                </div>
                                <div class="mega-dropdown-footer">
                                    <a href="{{ route('services') }}" class="btn-all-services">View All Services <i
                                            class="fas fa-arrow-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </li>
                    @if(\App\Models\Package::where('is_active', true)->exists())
                    <li class="nav-item {{ request()->routeIs('pricing') ? 'active' : '' }}">
                        <a href="{{ route('pricing') }}" class="nav-link">Pricing</a>
                    </li>
                    @endif
                    @if(\App\Models\Industry::active()->exists())
                    <li class="nav-item {{ request()->routeIs('industries*') ? 'active' : '' }}">
                        <a href="{{ route('industries') }}" class="nav-link">Industries</a>
                    </li>
                    @endif
                    <li class="nav-item {{ request()->routeIs('projects*') ? 'active' : '' }}">
                        <a href="{{ route('projects') }}" class="nav-link">Projects</a>
                    </li>
                    <li class="nav-item {{ request()->routeIs('blog*') ? 'active' : '' }}">
                        <a href="{{ route('blog') }}" class="nav-link">Blog</a>
                    </li>
                    <li class="nav-item {{ request()->routeIs('contact') ? 'active' : '' }}">
                        <a href="{{ route('contact') }}" class="nav-link">Contact</a>
                    </li>
                    <li class="nav-item {{ request()->routeIs('landing') ? 'active' : '' }}">
                        <a href="{{ route('landing') }}" class="nav-link">Get Started</a>
                    </li>
                </ul>

                <!-- CTA -->
                <div class="navbar-cta">
                    <a href="https://wa.me/{{ \App\Models\Setting::get('whatsapp_number', '919999999999') }}"
                        target="_blank" class="btn-whatsapp" title="WhatsApp Us">
                        <i class="fab fa-whatsapp"></i>
                    </a>
                    <a href="{{ route('contact') }}" class="btn btn-primary">Get Free Quote</a>
                </div>

                <!-- Hamburger -->
                <button class="hamburger" id="hamburger" aria-label="Toggle Menu">
                    <span></span><span></span><span></span>
                </button>
            </nav>
        </div>
    </header>

    <!-- Mobile Menu Overlay -->
    <div class="mobile-overlay" id="mobileOverlay"></div>

    <!-- Main Content -->
    <main id="main-content">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="site-footer">
        <div class="footer-top">
            <div class="container">
                <div class="footer-grid">
                    <!-- About -->
                    <div class="footer-col footer-about">
                        @if (\App\Models\Setting::get('site_logo'))
                            <img src="{{ asset('storage/' . \App\Models\Setting::get('site_logo')) }}"
                                alt="JayVisionX — Digital Marketing &amp; Website Development Company" class="footer-logo" loading="lazy" decoding="async">
                        @else
                            <img src="{{ asset('images/logo.png') }}"
                                alt="JayVisionX — Digital Marketing &amp; Website Development Company" class="footer-logo" loading="lazy" decoding="async">
                        @endif
                        <p>{{ \App\Models\Setting::get('footer_about', 'JayVisionX is a leading Digital Growth & Technology Company in Delhi NCR. We help businesses grow with powerful digital strategies, stunning websites, and result-driven marketing campaigns.') }}
                        </p>
                        <div class="footer-socials">
                            @if (\App\Models\Setting::get('facebook_url'))
                                <a href="{{ \App\Models\Setting::get('facebook_url') }}" target="_blank"
                                    rel="noopener"><i class="fab fa-facebook-f"></i></a>
                            @endif
                            @if (\App\Models\Setting::get('instagram_url'))
                                <a href="{{ \App\Models\Setting::get('instagram_url') }}" target="_blank"
                                    rel="noopener"><i class="fab fa-instagram"></i></a>
                            @endif
                            @if (\App\Models\Setting::get('linkedin_url'))
                                <a href="{{ \App\Models\Setting::get('linkedin_url') }}" target="_blank"
                                    rel="noopener"><i class="fab fa-linkedin-in"></i></a>
                            @endif
                            @if (\App\Models\Setting::get('twitter_url'))
                                <a href="{{ \App\Models\Setting::get('twitter_url') }}" target="_blank"
                                    rel="noopener"><i class="fab fa-x-twitter"></i></a>
                            @endif
                            @if (\App\Models\Setting::get('youtube_url'))
                                <a href="{{ \App\Models\Setting::get('youtube_url') }}" target="_blank"
                                    rel="noopener"><i class="fab fa-youtube"></i></a>
                            @endif
                        </div>
                    </div>

                    <!-- Services Links -->
                    <div class="footer-col">
                        <h4 class="footer-heading">Our Services</h4>
                        <ul class="footer-links">
                            @php $footerServices = \App\Models\Service::active()->take(8)->get(); @endphp
                            @foreach ($footerServices as $fs)
                                <li><a href="{{ route('services.show', $fs->slug) }}"><i
                                            class="fas fa-chevron-right"></i> {{ $fs->title }}</a></li>
                            @endforeach
                        </ul>
                    </div>

                    <!-- Quick Links -->
                    <div class="footer-col">
                        <h4 class="footer-heading">Quick Links</h4>
                        <ul class="footer-links">
                            <li><a href="{{ route('home') }}"><i class="fas fa-chevron-right"></i> Home</a></li>
                            <li><a href="{{ route('about') }}"><i class="fas fa-chevron-right"></i> About Us</a></li>
                            <li><a href="{{ route('services') }}"><i class="fas fa-chevron-right"></i> Services</a>
                            </li>
                            <li><a href="{{ route('projects') }}"><i class="fas fa-chevron-right"></i> Projects</a>
                            </li>
                            <li><a href="{{ route('blog') }}"><i class="fas fa-chevron-right"></i> Blog</a></li>
                            <li><a href="{{ route('contact') }}"><i class="fas fa-chevron-right"></i> Contact Us</a>
                            </li>
                            <li><a href="{{ route('landing') }}"><i class="fas fa-chevron-right"></i> Get Started</a>
                            </li>
                            <li><a href="{{ route('privacy') }}"><i class="fas fa-chevron-right"></i> Privacy Policy</a>
                            </li>
                            <li><a href="{{ route('terms') }}"><i class="fas fa-chevron-right"></i> Terms &amp; Conditions</a>
                            </li>
                        </ul>
                    </div>

                    <!-- Contact & Newsletter -->
                    <div class="footer-col">
                        <h4 class="footer-heading">Contact Us</h4>
                        <ul class="footer-contact-list">
                            <li>
                                <i class="fas fa-map-marker-alt"></i>
                                <span>{{ \App\Models\Setting::get('site_address', 'Delhi NCR, India') }}</span>
                            </li>
                            <li>
                                <i class="fas fa-phone"></i>
                                <a
                                    href="tel:{{ \App\Models\Setting::get('site_phone') }}">{{ \App\Models\Setting::get('site_phone', '+91-9999999999') }}</a>
                            </li>
                            <li>
                                <i class="fas fa-envelope"></i>
                                <a
                                    href="mailto:{{ \App\Models\Setting::get('site_email') }}">{{ \App\Models\Setting::get('site_email', 'info@jayvisionx.com') }}</a>
                            </li>
                        </ul>

                        <div class="footer-newsletter">
                            <h5>Newsletter</h5>
                            <form action="{{ route('newsletter') }}" method="POST" class="newsletter-form">
                                @csrf
                                <div class="newsletter-input-group">
                                    <input type="email" name="email" placeholder="Your email address" required>
                                    <button type="submit"><i class="fas fa-paper-plane"></i></button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <div class="container">
                <div class="footer-bottom-inner">
                    <p>&copy; {{ date('Y') }} <strong>JayVisionX</strong>. All Rights Reserved. | Digital Growth
                        & Technology Company in Delhi NCR</p>
                    <p>Designed & Developed with <i class="fas fa-heart text-orange"></i> by JayVisionX Team</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Floating Buttons -->
    <div class="floating-buttons">
        <a href="https://wa.me/{{ \App\Models\Setting::get('whatsapp_number', '919999999999') }}?text=Hello%20JayVisionX!%20I%20need%20digital%20marketing%20services."
            target="_blank" class="float-btn whatsapp-float" title="Chat on WhatsApp">
            <i class="fab fa-whatsapp"></i>
            <span class="float-label">WhatsApp</span>
        </a>
        <a href="tel:{{ \App\Models\Setting::get('site_phone', '+91-9999999999') }}" class="float-btn call-float"
            title="Call Us Now">
            <i class="fas fa-phone"></i>
            <span class="float-label">Call Now</span>
        </a>
    </div>

    <!-- Back to Top -->
    <button class="back-to-top" id="backToTop" title="Back to Top">
        <i class="fas fa-chevron-up"></i>
    </button>

    <!-- Support Chatbot -->
    <div class="chatbot" id="chatbot">
        <button class="chatbot-launcher" id="chatbotLauncher" aria-label="Chat with us">
            <i class="fas fa-comment-dots chatbot-launcher-open"></i>
            <i class="fas fa-times chatbot-launcher-close"></i>
            <span class="chatbot-launcher-label">Chat with us</span>
        </button>

        <div class="chatbot-panel" id="chatbotPanel" role="dialog" aria-label="Support chat">
            <div class="chatbot-header">
                <div class="chatbot-header-info">
                    <div class="chatbot-avatar"><i class="fas fa-headset"></i></div>
                    <div>
                        <strong>JayVisionX Support</strong>
                        <span><span class="chatbot-dot"></span> Online — we reply instantly</span>
                    </div>
                </div>
                <button class="chatbot-close" id="chatbotClose" aria-label="Close chat"><i class="fas fa-chevron-down"></i></button>
            </div>

            @php
                $aiCfg = \App\Models\AiSetting::current();
                $aiWelcome = $aiCfg->welcome_message
                    ?: "👋 Hi! Welcome to JayVisionX. I'm your AI assistant — ask me about our services, pricing or projects. What are you looking to build or grow?";
                $aiSuggestions = is_array($aiCfg->suggested_questions) && $aiCfg->suggested_questions
                    ? $aiCfg->suggested_questions
                    : ['What services do you offer?', 'How much does a website cost?', 'Request a custom quote'];
            @endphp
            <div class="chatbot-messages" id="chatbotMessages">
                <div class="chatbot-msg bot">{{ $aiWelcome }}</div>
                <div class="chatbot-suggestions" id="chatbotSuggestions">
                    @foreach($aiSuggestions as $sg)
                    <button type="button">{{ $sg }}</button>
                    @endforeach
                </div>
                <div class="chatbot-quickactions" id="chatbotQuickActions">
                    <button type="button" data-intent="quote"><i class="fas fa-file-invoice-dollar"></i> Request a Quote</button>
                    <button type="button" data-intent="callback"><i class="fas fa-phone-volume"></i> Request a Callback</button>
                    <button type="button" data-intent="human"><i class="fas fa-headset"></i> Talk to Human</button>
                </div>
            </div>

            <!-- Lead capture form (hidden until a quick action is chosen) -->
            <form class="chatbot-lead-form" id="chatbotLeadForm" autocomplete="off" hidden>
                <div class="chatbot-lead-title" id="chatbotLeadTitle">Share your details</div>
                <input type="text" name="name" placeholder="Your name *" maxlength="120" required>
                <input type="email" name="email" placeholder="Email *" maxlength="120" required>
                <input type="tel" name="phone" placeholder="Phone (optional)" maxlength="40">
                <select name="project_type" id="chatbotProjectType" hidden>
                    <option value="website">Website Development</option>
                    <option value="android">Android App</option>
                    <option value="webapp">Web Application</option>
                    <option value="other">Other / Custom</option>
                </select>
                <textarea name="message" placeholder="Anything else? (optional)" rows="2" maxlength="1000"></textarea>
                <label class="chatbot-consent">
                    <input type="checkbox" name="consent" value="1" required>
                    <span>I agree to be contacted about my enquiry. <a href="{{ route('privacy') }}" target="_blank" rel="noopener">Privacy Policy</a></span>
                </label>
                <div class="chatbot-lead-actions">
                    <button type="button" class="chatbot-lead-cancel" id="chatbotLeadCancel">Back</button>
                    <button type="submit" class="chatbot-lead-submit">Submit</button>
                </div>
            </form>

            <form class="chatbot-input" id="chatbotForm" autocomplete="off">
                <input type="text" id="chatbotInput" placeholder="Type your message..." maxlength="1000" required>
                <button type="submit" aria-label="Send"><i class="fas fa-paper-plane"></i></button>
            </form>
            <div class="chatbot-foot"><i class="fas fa-robot"></i> AI assistant · Powered by JayVisionX</div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="{{ asset('js/app.js') }}?v={{ @filemtime(public_path('js/app.js')) ?: 1 }}"></script>

    <!-- JayVisionX analytics events (dataLayer -> GTM -> GA4). No PII; respects consent; de-dupes. -->
    <script>
        (function () {
            window.dataLayer = window.dataLayer || [];

            // Tracking is on unless the visitor opted out, or a consent tool denied analytics.
            function consentGranted() {
                try { if (localStorage.getItem('jvx_analytics_optout') === '1') return false; } catch (e) {}
                if (window.jvxConsentDenied === true) return false;
                return true;
            }
            window.jvxOptOut = function () { try { localStorage.setItem('jvx_analytics_optout', '1'); } catch (e) {} };
            window.jvxOptIn  = function () { try { localStorage.removeItem('jvx_analytics_optout'); } catch (e) {} };

            var recent = {}; // drop identical events fired within a short window
            function jvxTrack(event, params) {
                if (!event || !consentGranted()) return;
                params = params || {};
                var key = event + '|' + (params.ref || '') + '|' + (params.location || '') + '|' + (params.source || '');
                var now = Date.now();
                if (recent[key] && (now - recent[key]) < 1200) return;
                recent[key] = now;
                var payload = { event: event };
                for (var k in params) { if (Object.prototype.hasOwnProperty.call(params, k) && params[k] !== '' && params[k] != null) payload[k] = params[k]; }
                try { window.dataLayer.push(payload); } catch (e) {}
            }
            window.jvxTrack = jvxTrack;

            // A coarse section hint only — never the phone number or email address itself.
            function locationOf(el) {
                if (el.closest('#chatbot, .chatbot')) return 'chatbot';
                if (el.closest('header, .site-header, .navbar, nav')) return 'header';
                if (el.closest('footer, .site-footer')) return 'footer';
                if (el.closest('.page-banner')) return 'banner';
                return 'body';
            }

            // Contact-intent clicks (capture phase so it records before navigation).
            document.addEventListener('click', function (e) {
                var a = e.target.closest('a, button');
                if (!a) return;
                var href = (a.getAttribute('href') || '').toLowerCase();
                if (href.indexOf('wa.me') > -1 || href.indexOf('api.whatsapp.com') > -1 ||
                    a.classList.contains('btn-whatsapp') || a.classList.contains('btn-whatsapp-lg')) {
                    jvxTrack('whatsapp_click', { location: locationOf(a) });
                } else if (href.indexOf('tel:') === 0) {
                    jvxTrack('phone_click', { location: locationOf(a) });
                } else if (href.indexOf('mailto:') === 0) {
                    jvxTrack('email_click', { location: locationOf(a) });
                }
            }, true);

            // One-shot page-view events declared via <body data-jvx-view="...">.
            document.addEventListener('DOMContentLoaded', function () {
                var v = document.body.getAttribute('data-jvx-view');
                if (v) jvxTrack(v, { ref: document.body.getAttribute('data-jvx-ref') || '' });
            });
        })();
    </script>

    <!-- Support Chatbot -->
    <script>
        (function () {
            var chatbot = document.getElementById('chatbot');
            var launcher = document.getElementById('chatbotLauncher');
            var closeBtn = document.getElementById('chatbotClose');
            var form = document.getElementById('chatbotForm');
            var input = document.getElementById('chatbotInput');
            var messages = document.getElementById('chatbotMessages');
            var suggestions = document.getElementById('chatbotSuggestions');
            if (!chatbot || !form) return;

            var csrf = document.querySelector('meta[name="csrf-token"]');
            csrf = csrf ? csrf.getAttribute('content') : '';
            var sessionToken = null;
            try { sessionToken = localStorage.getItem('jvx_chat_token'); } catch (e) {}
            var busy = false;

            function toggle(open) {
                chatbot.classList.toggle('open', open);
                if (open) setTimeout(function () { input.focus(); }, 250);
            }
            launcher.addEventListener('click', function () { toggle(!chatbot.classList.contains('open')); });
            closeBtn.addEventListener('click', function () { toggle(false); });

            function escapeHtml(s) {
                return s.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
            }
            function linkify(s) {
                return s
                    .replace(/(https?:\/\/[^\s]+)/g, '<a href="$1" target="_blank" rel="noopener">$1</a>')
                    .replace(/\n/g, '<br>');
            }
            function addMessage(text, who) {
                var div = document.createElement('div');
                div.className = 'chatbot-msg ' + who;
                div.innerHTML = who === 'bot' ? linkify(escapeHtml(text)) : escapeHtml(text);
                messages.appendChild(div);
                messages.scrollTop = messages.scrollHeight;
                return div;
            }
            function showTyping() {
                var div = document.createElement('div');
                div.className = 'chatbot-msg bot chatbot-typing';
                div.innerHTML = '<span></span><span></span><span></span>';
                messages.appendChild(div);
                messages.scrollTop = messages.scrollHeight;
                return div;
            }

            function send(text) {
                if (busy || !text.trim()) return;
                busy = true;
                if (suggestions) suggestions.remove();
                addMessage(text, 'user');
                input.value = '';
                var typing = showTyping();

                fetch('{{ route('chatbot.reply') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrf,
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({ message: text, session_token: sessionToken })
                })
                .then(function (r) { return r.json(); })
                .then(function (data) {
                    typing.remove();
                    if (data && data.session_token) {
                        sessionToken = data.session_token;
                        try { localStorage.setItem('jvx_chat_token', sessionToken); } catch (e) {}
                    }
                    var reply = (data && data.reply) ? data.reply : "Sorry, something went wrong. Please call us or try again.";
                    addMessage(reply, 'bot');
                })
                .catch(function () {
                    typing.remove();
                    addMessage("Sorry, I couldn't connect. Please try again or contact us directly.", 'bot');
                })
                .finally(function () { busy = false; });
            }

            form.addEventListener('submit', function (e) {
                e.preventDefault();
                send(input.value);
            });
            if (suggestions) {
                suggestions.querySelectorAll('button').forEach(function (b) {
                    b.addEventListener('click', function () { send(b.textContent); });
                });
            }

            // --- Quick actions + lead capture (Talk to Human / Callback / Quote) ---
            var quickActions = document.getElementById('chatbotQuickActions');
            var leadForm = document.getElementById('chatbotLeadForm');
            var leadTitle = document.getElementById('chatbotLeadTitle');
            var leadCancel = document.getElementById('chatbotLeadCancel');
            var projectType = document.getElementById('chatbotProjectType');
            var currentIntent = null;

            var INTENT_LABELS = {
                quote: 'Request a Quote — share your details',
                callback: 'Request a Callback — share your details',
                human: 'Talk to a human — share your details'
            };

            function openLeadForm(intent) {
                currentIntent = intent;
                if (leadTitle) leadTitle.textContent = INTENT_LABELS[intent] || 'Share your details';
                if (projectType) projectType.hidden = (intent !== 'quote');
                leadForm.hidden = false;
                form.hidden = true;
                var n = leadForm.querySelector('input[name="name"]');
                if (n) setTimeout(function () { n.focus(); }, 100);
            }
            function closeLeadForm() {
                leadForm.hidden = true;
                form.hidden = false;
            }

            if (quickActions) {
                quickActions.querySelectorAll('button').forEach(function (b) {
                    b.addEventListener('click', function () { openLeadForm(b.getAttribute('data-intent')); });
                });
            }
            if (leadCancel) leadCancel.addEventListener('click', closeLeadForm);

            if (leadForm) {
                leadForm.addEventListener('submit', function (e) {
                    e.preventDefault();
                    if (busy) return;
                    var fd = leadForm.querySelector('input[name="consent"]');
                    if (fd && !fd.checked) { fd.focus(); return; }
                    busy = true;
                    var btn = leadForm.querySelector('.chatbot-lead-submit');
                    if (btn) { btn.disabled = true; btn.textContent = 'Sending...'; }

                    var payload = {
                        session_token: sessionToken,
                        intent: currentIntent,
                        name: leadForm.name.value,
                        email: leadForm.email.value,
                        phone: leadForm.phone.value,
                        message: leadForm.message.value,
                        consent: fd && fd.checked ? 1 : 0
                    };
                    if (currentIntent === 'quote' && projectType) payload.project_type = projectType.value;

                    fetch('{{ route('chatbot.lead') }}', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf, 'X-Requested-With': 'XMLHttpRequest' },
                        body: JSON.stringify(payload)
                    })
                    .then(function (r) { return r.json(); })
                    .then(function (data) {
                        closeLeadForm();
                        if (quickActions) quickActions.remove();
                        leadForm.reset();
                        addMessage(data.reply || 'Thanks! Our team will get back to you.', 'bot');
                        // Track only a confirmed, successful lead (no PII in the payload).
                        if (data && data.ok === true && window.jvxTrack) {
                            window.jvxTrack('chatbot_lead', { intent: currentIntent || 'general', source: 'chatbot' });
                            if (currentIntent === 'quote') {
                                window.jvxTrack('quote_request', { source: 'chatbot' });
                            }
                        }
                    })
                    .catch(function () {
                        closeLeadForm();
                        addMessage("Sorry, we couldn't submit that. Please call or WhatsApp us.", 'bot');
                    })
                    .finally(function () {
                        busy = false;
                        if (btn) { btn.disabled = false; btn.textContent = 'Submit'; }
                    });
                });
            }
        })();
    </script>

    @yield('scripts')

    <!-- Google Analytics (GA4) + Google Ads -->
    @php
        $ga4   = \App\Models\Setting::get('google_analytics');
        $adsId = \App\Models\Setting::get('google_ads_id');
        $gtagLoadId = $ga4 ?: $adsId;
    @endphp
    @if ($gtagLoadId)
        <script async src="https://www.googletagmanager.com/gtag/js?id={{ $gtagLoadId }}"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag() { dataLayer.push(arguments); }
            gtag('js', new Date());
            @if ($ga4)   gtag('config', '{{ $ga4 }}');   @endif
            @if ($adsId) gtag('config', '{{ $adsId }}'); @endif
        </script>
    @endif

    <!-- Hide preloader once the page has loaded -->
    <script>
        (function () {
            var pl = document.getElementById('jvx-preloader');
            if (!pl) return;
            function hide() { pl.classList.add('is-hidden'); setTimeout(function () { pl.style.display = 'none'; }, 600); }
            if (document.readyState === 'complete') { hide(); }
            else { window.addEventListener('load', hide); }
            // Safety: never let the preloader get stuck.
            setTimeout(hide, 6000);
        })();
    </script>

</body>

</html>
