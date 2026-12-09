@extends('frontend.layouts.app')
@section('meta_title', 'Method Not Allowed (405) - JayVisionX')
@section('meta_description', 'This page cannot be accessed this way.')
@section('content')

    <section class="error-page">
        <div class="container">
            <div class="error-inner" data-aos="fade-up">
                <div class="error-code">405</div>
                <h1 class="error-title">This Page Can't Be Opened Directly</h1>
                <p class="error-text">
                    The link you followed points to an action that isn't available as a
                    regular page. Nothing is broken &mdash; let's get you back on track.
                </p>
                <div class="error-actions">
                    <a href="{{ route('home') }}" class="btn btn-primary btn-lg">
                        <i class="fas fa-home"></i> Back to Home
                    </a>
                    <a href="{{ route('contact') }}" class="btn btn-outline-primary btn-lg">
                        <i class="fas fa-headset"></i> Contact Us
                    </a>
                </div>
                <div class="error-links">
                    <span>Popular pages:</span>
                    <a href="{{ route('services') }}">Services</a>
                    <a href="{{ route('projects') }}">Projects</a>
                    <a href="{{ route('blog') }}">Blog</a>
                    <a href="{{ route('about') }}">About</a>
                </div>
            </div>
        </div>
    </section>

@endsection
