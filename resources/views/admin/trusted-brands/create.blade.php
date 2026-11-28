@extends('admin.layouts.app')
@section('title', isset($brand) ? 'Edit Brand' : 'Add Brand')
@section('content')
<div class="page-header-row">
    <h2>{{ isset($brand) ? 'Edit Brand' : 'Add Brand' }}</h2>
    <a href="{{ route('admin.trusted-brands.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Back</a>
</div>
<div class="admin-form-card">
    <form action="{{ isset($brand) ? route('admin.trusted-brands.update',$brand->id) : route('admin.trusted-brands.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if(isset($brand)) @method('PUT') @endif

        <div class="form-group">
            <label>Brand / Client Name *</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $brand->name ?? '') }}" required placeholder="e.g. UP Police, Kairali Ayurvedic Group">
        </div>

        <div class="form-group">
            <label>Logo <small class="text-muted">(PNG / SVG / JPG · transparent preferred · max 1 MB)</small></label>
            <input type="file" name="logo" class="form-control" accept="image/*">
            <small class="text-muted">No logo? Leave empty — the brand name will slide as a text badge.</small>
            @if(isset($brand) && $brand->logo)
            <img src="{{ asset('storage/'.$brand->logo) }}" alt="logo" class="preview-img" style="object-fit:contain;background:#f6f9fe;padding:6px;max-height:70px">
            @endif
        </div>

        <div class="form-row-2">
            <div class="form-group">
                <label>Website URL (optional)</label>
                <input type="url" name="website_url" class="form-control" value="{{ old('website_url', $brand->website_url ?? '') }}" placeholder="https://example.com">
            </div>
            <div class="form-group">
                <label>Sort Order</label>
                <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', $brand->sort_order ?? 0) }}">
            </div>
        </div>

        <div class="form-check-group" style="margin-bottom:8px">
            <label class="form-check-label">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $brand->is_active ?? true) ? 'checked' : '' }}> Active (show on website)
            </label>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary btn-lg"><i class="fas fa-save"></i> {{ isset($brand) ? 'Update' : 'Save' }}</button>
            <a href="{{ route('admin.trusted-brands.index') }}" class="btn btn-secondary btn-lg">Cancel</a>
        </div>
    </form>
</div>
@endsection
