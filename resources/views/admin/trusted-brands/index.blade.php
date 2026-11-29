@extends('admin.layouts.app')
@section('title','Trusted Brands')
@section('content')

<div class="page-header-row">
    <h2>Trusted Brands <span class="count-badge">{{ $brands->total() }}</span></h2>
    <a href="{{ route('admin.trusted-brands.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Add Brand</a>
</div>

<p class="text-muted" style="margin:-8px 0 20px">These logos slide in the “Trusted by growing businesses” section below the hero on the homepage.</p>

{{-- ===== Section settings (heading + Google review card) ===== --}}
<div class="admin-form-card" style="margin-bottom:24px">
    <h3 class="section-heading" style="margin-top:0"><i class="fas fa-sliders-h"></i> Section Settings</h3>
    <form action="{{ route('admin.trusted-brands.settings') }}" method="POST">
        @csrf
        <div class="form-group">
            <label>Eyebrow (small heading above)</label>
            <input type="text" name="trusted_eyebrow" class="form-control" value="{{ $section['eyebrow'] }}" placeholder="Businesses growing with JayVisionX">
        </div>
        <div class="form-group">
            <label>Heading</label>
            <input type="text" name="trusted_heading" class="form-control" value="{{ $section['heading'] }}" placeholder="Trusted by growing businesses.">
        </div>
        <div class="form-group">
            <label>Sub-heading</label>
            <textarea name="trusted_subheading" class="form-control" rows="2" placeholder="Short line about who you serve...">{{ $section['subheading'] }}</textarea>
        </div>

        <h4 style="margin:18px 0 10px;font-size:.95rem;color:#0a1628"><i class="fab fa-google" style="color:#4285F4"></i> Google Review Card</h4>
        <div class="form-check-group" style="margin-bottom:12px">
            <label class="form-check-label">
                <input type="checkbox" name="google_review_show" value="1" {{ $section['review_show'] ? 'checked' : '' }}> Show the Google review card
            </label>
        </div>
        <div class="form-row-3">
            <div class="form-group">
                <label>Rating (0–5)</label>
                <input type="number" step="0.1" min="0" max="5" name="google_review_rating" class="form-control" value="{{ $section['review_rating'] }}">
            </div>
            <div class="form-group">
                <label>Review count</label>
                <input type="number" min="0" name="google_review_count" class="form-control" value="{{ $section['review_count'] }}" placeholder="e.g. 150">
            </div>
            <div class="form-group">
                <label>Reviews link (optional)</label>
                <input type="url" name="google_review_url" class="form-control" value="{{ $section['review_url'] }}" placeholder="https://g.page/...">
            </div>
        </div>
        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save Section Settings</button>
    </form>
</div>

{{-- ===== Brand logos ===== --}}
<div class="admin-table-wrapper">
    <table class="admin-table">
        <thead><tr><th>Sr. No.</th><th>Logo</th><th>Name</th><th>Website</th><th>Order</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
            @forelse($brands as $b)
            <tr>
                <td>{{ $brands->firstItem() + $loop->index }}</td>
                <td>
                    @if($b->logo)
                    <img src="{{ asset('storage/'.$b->logo) }}" alt="{{ $b->name }}" style="width:64px;height:40px;object-fit:contain;background:#f6f9fe;border-radius:7px;padding:3px">
                    @else
                    <span class="badge badge-no">Text only</span>
                    @endif
                </td>
                <td><strong>{{ $b->name }}</strong></td>
                <td>
                    @if($b->website_url)
                    <a href="{{ $b->website_url }}" target="_blank" rel="noopener"><i class="fas fa-external-link-alt"></i></a>
                    @else <span class="text-muted">—</span> @endif
                </td>
                <td>{{ $b->sort_order }}</td>
                <td><span class="badge {{ $b->is_active ? 'badge-yes':'badge-no' }}">{{ $b->is_active ? 'Active':'Inactive' }}</span></td>
                <td class="actions-cell">
                    <a href="{{ route('admin.trusted-brands.edit',$b->id) }}" class="btn-sm btn-edit"><i class="fas fa-edit"></i></a>
                    <form action="{{ route('admin.trusted-brands.destroy',$b->id) }}" method="POST" style="display:inline" onsubmit="return confirm('Delete this brand?')">@csrf @method('DELETE')<button type="submit" class="btn-sm btn-delete"><i class="fas fa-trash"></i></button></form>
                </td>
            </tr>
            @empty
            <tr><td colspan="8" class="text-center">No brands yet. Add your first client logo.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
{{ $brands->links('admin.partials.pagination') }}

@endsection
