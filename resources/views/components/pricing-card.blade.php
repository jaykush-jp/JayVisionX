@props(['package'])
@php
    $p = $package;
    // Hide the auto-generated placeholder description ("X package by JayVisionX.")
    $showDesc = $p->description && ! \Illuminate\Support\Str::endsWith(trim($p->description), 'package by JayVisionX.');
    $svcTitle = $p->relationLoaded('service') ? optional($p->service)->title : null;
@endphp
<div class="pricing-card">
    @if($p->tier)<span class="pricing-tier">{{ ucfirst($p->tier) }}</span>@endif
    <h3 class="pricing-name">{{ $p->name }}</h3>
    <div class="pricing-price">{{ $p->price_label }}</div>
    @if($p->estimated_timeline)
        <div class="pricing-timeline"><i class="fas fa-clock"></i> {{ $p->estimated_timeline }}</div>
    @endif
    @if($showDesc)<p class="pricing-desc">{{ $p->description }}</p>@endif
    @if(!empty($p->features))
        <ul class="pricing-features">
            @foreach($p->features as $f)
                <li><i class="fas fa-check"></i> <span>{{ $f }}</span></li>
            @endforeach
        </ul>
    @endif
    <a href="{{ route('contact') }}{{ $svcTitle ? '#service='.rawurlencode($svcTitle) : '' }}" class="btn btn-primary btn-full pricing-cta">Get a Quote</a>
    @if($p->tax_note)<small class="pricing-note">{{ $p->tax_note }}</small>@endif
</div>
