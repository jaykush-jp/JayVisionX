@extends('admin.layouts.app')
@section('title','API Credentials')
@section('content')
@php
    // Brand look per provider: icon (Font Awesome), gradient colour, docs link.
    $brands = [
        'anthropic' => ['name' => 'Anthropic · Claude',  'icon' => 'fas fa-atom',                 'grad' => 'linear-gradient(135deg,#D97757,#E89B80)', 'url' => 'https://console.anthropic.com'],
        'gemini'    => ['name' => 'Google Gemini',        'icon' => 'fas fa-wand-magic-sparkles',  'grad' => 'linear-gradient(135deg,#4285F4,#9B72F7)', 'url' => 'https://aistudio.google.com'],
        'openai'    => ['name' => 'OpenAI · GPT',          'icon' => 'fas fa-brain',                'grad' => 'linear-gradient(135deg,#10A37F,#1BD4A0)', 'url' => 'https://platform.openai.com'],
        'deepseek'  => ['name' => 'DeepSeek',              'icon' => 'fas fa-water',                'grad' => 'linear-gradient(135deg,#4D6BFE,#7D95FF)', 'url' => 'https://platform.deepseek.com'],
        'grok'      => ['name' => 'Grok · xAI',            'icon' => 'fab fa-x-twitter',            'grad' => 'linear-gradient(135deg,#1f2937,#4b5563)', 'url' => 'https://console.x.ai'],
        'mistral'   => ['name' => 'Mistral AI',            'icon' => 'fas fa-wind',                 'grad' => 'linear-gradient(135deg,#FA520F,#FF8A4C)', 'url' => 'https://console.mistral.ai'],
        'google'    => ['name' => 'Google',                'icon' => 'fab fa-google',               'grad' => 'linear-gradient(135deg,#4285F4,#34A853)', 'url' => 'https://console.cloud.google.com'],
        'meta'      => ['name' => 'Meta · FB & Instagram', 'icon' => 'fab fa-meta',                 'grad' => 'linear-gradient(135deg,#0866FF,#C13584)', 'url' => 'https://developers.facebook.com'],
        'linkedin'  => ['name' => 'LinkedIn',              'icon' => 'fab fa-linkedin-in',          'grad' => 'linear-gradient(135deg,#0A66C2,#2E8FE0)', 'url' => 'https://www.linkedin.com/developers'],
    ];
    $fallback = ['name' => 'Provider', 'icon' => 'fas fa-key', 'grad' => 'linear-gradient(135deg,#64748b,#94a3b8)', 'url' => null];
    // Map a group name to a provider slug (non-AI groups are one provider each).
    $groupSlug = ['Google' => 'google', 'Meta (Facebook & Instagram)' => 'meta', 'LinkedIn' => 'linkedin'];
@endphp
<div class="page-header-row">
    <h2><i class="fas fa-key" style="color:var(--primary)"></i> API Credentials</h2>
    <a href="{{ route('admin.integrations.index') }}" class="btn btn-secondary"><i class="fas fa-plug"></i> Integrations</a>
</div>

@if(session('success'))
<div class="alert alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
@endif
@if($errors->any())
<div class="alert alert-danger">
    <i class="fas fa-exclamation-circle"></i>
    <ul style="margin:0;padding-left:18px">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
</div>
@endif

<div class="cred-intro">
    <p>Saari third-party API keys yahin se manage karein — AI providers, Google, Meta aur LinkedIn. Values <strong>encrypted</strong> store hoti hain (database me, <code>.env</code> me nahi).</p>
    <p>Secret fields par <em>"saved — leave blank to keep"</em> dikhega: blank chhodne par purani value rahegi. Kisi key ko <strong>band</strong> karne ke liye uski <strong>Active</strong> tick hata dein. Poori tarah hatane ke liye <strong>Clear</strong> tick karein. Active AI provider aur model <a href="{{ route('admin.ai-settings.index') }}">AI Configuration</a> me chunein.</p>
</div>

<form action="{{ route('admin.credentials.update') }}" method="POST">
    @csrf

    @foreach($groups as $group => $fields)
    <div class="cred-group-title">{{ $group }}</div>

    @if($group === 'AI Provider Keys')
        {{-- Each AI key is its own branded card --}}
        <div class="cred-grid">
            @foreach($fields as $key => $f)
                @php $slug = explode('.', $key)[1] ?? ''; $b = $brands[$slug] ?? $fallback; @endphp
                <div class="cred-card {{ $f['isSet'] && $f['active'] ? 'is-saved' : '' }}">
                    <div class="cred-card-head">
                        <span class="cred-logo" style="background:{{ $b['grad'] }}"><i class="{{ $b['icon'] }}"></i></span>
                        <div>
                            <div class="cred-name">{{ $b['name'] }}</div>
                            @if($b['url'])<div class="cred-sub"><a href="{{ $b['url'] }}" target="_blank" rel="noopener">{{ $f['hint'] ?? parse_url($b['url'], PHP_URL_HOST) }} <i class="fas fa-arrow-up-right-from-square" style="font-size:.66em"></i></a></div>@endif
                        </div>
                    </div>
                    @include('admin.credentials._field', ['key' => $key, 'f' => $f])
                </div>
            @endforeach
        </div>
    @else
        {{-- One card per provider, all its fields inside --}}
        @php $slug = $groupSlug[$group] ?? ''; $b = $brands[$slug] ?? $fallback; @endphp
        <div class="cred-grid">
            <div class="cred-card" style="grid-column:1/-1">
                <div class="cred-card-head">
                    <span class="cred-logo" style="background:{{ $b['grad'] }}"><i class="{{ $b['icon'] }}"></i></span>
                    <div>
                        <div class="cred-name">{{ $b['name'] }}</div>
                        @if($b['url'])<div class="cred-sub"><a href="{{ $b['url'] }}" target="_blank" rel="noopener">{{ parse_url($b['url'], PHP_URL_HOST) }} <i class="fas fa-arrow-up-right-from-square" style="font-size:.66em"></i></a></div>@endif
                    </div>
                </div>
                @foreach($fields as $key => $f)
                    @include('admin.credentials._field', ['key' => $key, 'f' => $f])
                @endforeach
            </div>
        </div>
    @endif
    @endforeach

    <div class="cred-save-bar">
        <button type="submit" class="btn btn-primary btn-lg"><i class="fas fa-save"></i> Save Credentials</button>
    </div>
</form>

<div class="cred-intro" style="margin-top:18px;background:#fff">
    <p style="margin:0;font-size:.82rem"><i class="fas fa-shield-alt" style="color:var(--primary)"></i> Encryption <code>APP_KEY</code> par depend karti hai. Agar <code>APP_KEY</code> kabhi change / rotate ho, to saari saved credentials dobara enter karni hongi.</p>
</div>
@endsection
