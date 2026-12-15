@extends('admin.layouts.app')
@section('title', isset($industry) ? 'Edit Industry' : 'Add Industry')
@section('content')
<div class="page-header-row">
    <h2>{{ isset($industry) ? 'Edit Industry' : 'Add New Industry' }}</h2>
    <a href="{{ route('admin.industries.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Back</a>
</div>
<div class="admin-form-card">
    <form action="{{ isset($industry) ? route('admin.industries.update',$industry->id) : route('admin.industries.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if(isset($industry)) @method('PUT') @endif

        <div class="form-row-2">
            <div class="form-group">
                <label>Industry Name *</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $industry->name ?? '') }}" required placeholder="e.g. Restaurants &amp; Cafes">
            </div>
            <div class="form-group">
                <label>Icon <small style="color:#8496ad;font-weight:400">(Font Awesome class)</small></label>
                <input type="text" name="icon" class="form-control" value="{{ old('icon', $industry->icon ?? '') }}" placeholder="e.g. fas fa-utensils">
            </div>
        </div>

        <div class="form-group">
            <label>Short Description <small style="color:#8496ad;font-weight:400">(1-2 lines, shown on cards &amp; banner)</small></label>
            <input type="text" name="short_description" class="form-control" maxlength="500" value="{{ old('short_description', $industry->short_description ?? '') }}" placeholder="Digital marketing &amp; web solutions tailored for ...">
        </div>

        <div class="form-group">
            <label>Full Description <small style="color:#8496ad;font-weight:400">(HTML allowed)</small></label>
            <textarea name="description" class="form-control" rows="8">{{ old('description', $industry->description ?? '') }}</textarea>
        </div>

        <div class="form-group">
            <label>How We Help <small style="color:#8496ad;font-weight:400">(one point per line)</small></label>
            <textarea name="solutions_raw" class="form-control" rows="6" placeholder="Local SEO to rank in your city&#10;Google Ads for high-intent leads&#10;Conversion-focused website">{{ old('solutions_raw', isset($industry) && is_array($industry->solutions) ? implode("\n", $industry->solutions) : '') }}</textarea>
        </div>

        <div class="form-group">
            <label>Banner / Thumbnail Image <small style="color:#8496ad;font-weight:400">(JPG/PNG/WebP, max 2MB)</small></label>
            <input type="file" name="image" class="form-control" accept="image/*">
            @if(isset($industry) && $industry->image)
                <div style="margin-top:8px"><img src="{{ $industry->image_url }}" alt="" style="height:60px;border-radius:8px"></div>
            @endif
        </div>

        <hr style="margin:20px 0;border:none;border-top:1px solid #e6edf6">
        <h3 style="font-size:1rem;margin-bottom:12px;color:#5a6b85">SEO (optional — overrides defaults)</h3>
        <div class="form-group">
            <label>Meta Title</label>
            <input type="text" name="meta_title" class="form-control" value="{{ old('meta_title', $industry->meta_title ?? '') }}">
        </div>
        <div class="form-group">
            <label>Meta Description</label>
            <input type="text" name="meta_description" class="form-control" maxlength="500" value="{{ old('meta_description', $industry->meta_description ?? '') }}">
        </div>
        <div class="form-group">
            <label>Meta Keywords</label>
            <input type="text" name="meta_keywords" class="form-control" value="{{ old('meta_keywords', $industry->meta_keywords ?? '') }}">
        </div>

        <div class="form-row-2">
            <div class="form-group">
                <label>Sort Order</label>
                <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', $industry->sort_order ?? 0) }}">
            </div>
            <div class="form-check-group" style="align-items:center;gap:20px">
                <label class="form-check-label">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $industry->is_active ?? true) ? 'checked' : '' }}> Active
                </label>
                <label class="form-check-label">
                    <input type="checkbox" name="show_on_home" value="1" {{ old('show_on_home', $industry->show_on_home ?? false) ? 'checked' : '' }}> Show on Home
                </label>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary btn-lg"><i class="fas fa-save"></i> {{ isset($industry) ? 'Update Industry' : 'Save Industry' }}</button>
            <a href="{{ route('admin.industries.index') }}" class="btn btn-secondary btn-lg">Cancel</a>
        </div>
    </form>
</div>
@endsection
