@extends('admin.layouts.app')
@section('title','SEO Management')
@section('content')
<div class="page-header-row">
    <h2>SEO Management <span class="count-badge">{{ $entries->total() }}</span></h2>
    <a href="{{ route('admin.seo.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Add Page SEO</a>
</div>

<p class="text-muted" style="margin:-6px 0 16px">
    Per-page SEO overrides. A page listed here uses these values; every other page falls back to the
    global SEO defaults in <a href="{{ route('admin.settings.index') }}">Website Settings</a>.
</p>

<form method="GET" action="{{ route('admin.seo.index') }}" style="margin-bottom:16px;display:flex;gap:8px;max-width:420px">
    <input type="text" name="q" value="{{ $q }}" class="form-control" placeholder="Search URL, label or title…">
    <button class="btn btn-primary" type="submit"><i class="fas fa-search"></i></button>
    @if($q)<a href="{{ route('admin.seo.index') }}" class="btn btn-light">Clear</a>@endif
</form>

<div class="admin-table-wrapper">
    <table class="admin-table">
        <thead><tr><th>URL</th><th>Meta Title</th><th>Meta Description</th><th>Robots</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
            @forelse($entries as $e)
            @php
                $titleLen = mb_strlen((string) $e->meta_title);
                $descLen  = mb_strlen((string) $e->meta_description);
                $dupTitle = $e->meta_title && in_array(mb_strtolower(trim($e->meta_title)), $dupTitles, true);
                $dupDesc  = $e->meta_description && in_array(mb_strtolower(trim($e->meta_description)), $dupDescs, true);
            @endphp
            <tr>
                <td>
                    <strong>{{ $e->url_path }}</strong>
                    @if($e->label)<br><small class="text-muted">{{ $e->label }}</small>@endif
                </td>
                <td style="max-width:300px">
                    @if($e->meta_title)
                        {{ Str::limit($e->meta_title, 70) }}
                        <br><small class="{{ $titleLen > 60 ? 'text-danger' : 'text-muted' }}">{{ $titleLen }} chars</small>
                        @if($dupTitle)<span class="badge badge-no" title="Same title used on another page">Duplicate</span>@endif
                    @else
                        <span class="badge badge-no">Missing</span>
                    @endif
                </td>
                <td style="max-width:320px">
                    @if($e->meta_description)
                        {{ Str::limit($e->meta_description, 90) }}
                        <br><small class="{{ ($descLen < 50 || $descLen > 160) ? 'text-danger' : 'text-muted' }}">{{ $descLen }} chars</small>
                        @if($dupDesc)<span class="badge badge-no" title="Same description used on another page">Duplicate</span>@endif
                    @else
                        <span class="badge badge-no">Missing</span>
                    @endif
                </td>
                <td>
                    <span class="badge {{ $e->is_indexed ? 'badge-yes' : 'badge-no' }}">{{ $e->is_indexed ? 'index' : 'noindex' }}</span>
                    <span class="badge {{ $e->is_followed ? 'badge-yes' : 'badge-no' }}">{{ $e->is_followed ? 'follow' : 'nofollow' }}</span>
                </td>
                <td><span class="badge {{ $e->is_active ? 'badge-yes' : 'badge-no' }}">{{ $e->is_active ? 'Active' : 'Off' }}</span></td>
                <td class="actions-cell">
                    <a href="{{ route('admin.seo.edit', $e->id) }}" class="btn-sm btn-edit"><i class="fas fa-edit"></i></a>
                    <form action="{{ route('admin.seo.destroy', $e->id) }}" method="POST" style="display:inline" onsubmit="return confirm('Remove SEO override for {{ $e->url_path }}?')">@csrf @method('DELETE')<button type="submit" class="btn-sm btn-delete"><i class="fas fa-trash"></i></button></form>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="text-center">No per-page SEO entries yet. Pages use the global defaults until you add one.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
{{ $entries->links('admin.partials.pagination') }}
@endsection
