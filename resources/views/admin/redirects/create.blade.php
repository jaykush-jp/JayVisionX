@extends('admin.layouts.app')
@section('title', isset($redirect) ? 'Edit Redirect' : 'Add Redirect')
@section('content')
<div class="page-header-row">
    <h2>{{ isset($redirect) ? 'Edit Redirect' : 'Add New Redirect' }}</h2>
    <a href="{{ route('admin.redirects.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Back</a>
</div>
<div class="admin-form-card">
    <form action="{{ isset($redirect) ? route('admin.redirects.update',$redirect->id) : route('admin.redirects.store') }}" method="POST">
        @csrf
        @if(isset($redirect)) @method('PUT') @endif

        <div class="form-group">
            <label>From Path * <small style="color:#8496ad;font-weight:400">(the old URL path on this site, e.g. /old-service)</small></label>
            <input type="text" name="from_path" class="form-control" value="{{ old('from_path', $redirect->from_path ?? '') }}" required placeholder="/old-page">
        </div>

        <div class="form-group">
            <label>Redirect To * <small style="color:#8496ad;font-weight:400">(a path like /new-page, or a full https:// URL)</small></label>
            <input type="text" name="to_url" class="form-control" value="{{ old('to_url', $redirect->to_url ?? '') }}" required placeholder="/new-page">
        </div>

        <div class="form-row-2">
            <div class="form-group">
                <label>Redirect Type</label>
                <select name="status_code" class="form-control">
                    <option value="301" {{ old('status_code', $redirect->status_code ?? 301) == 301 ? 'selected' : '' }}>301 — Permanent (recommended for SEO)</option>
                    <option value="302" {{ old('status_code', $redirect->status_code ?? 301) == 302 ? 'selected' : '' }}>302 — Temporary</option>
                </select>
            </div>
            <div class="form-group">
                <label>Note (optional)</label>
                <input type="text" name="note" class="form-control" value="{{ old('note', $redirect->note ?? '') }}" placeholder="Why this redirect exists">
            </div>
        </div>

        <div class="form-check-group">
            <label class="form-check-label">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $redirect->is_active ?? true) ? 'checked' : '' }}> Active
            </label>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary btn-lg"><i class="fas fa-save"></i> {{ isset($redirect) ? 'Update Redirect' : 'Save Redirect' }}</button>
            <a href="{{ route('admin.redirects.index') }}" class="btn btn-secondary btn-lg">Cancel</a>
        </div>
    </form>
</div>
@endsection
