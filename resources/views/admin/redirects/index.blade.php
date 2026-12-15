@extends('admin.layouts.app')
@section('title', 'Manage Redirects')
@section('content')
<div class="page-header-row">
    <h2>Redirects <span class="count-badge">{{ $redirects->total() }}</span></h2>
    <a href="{{ route('admin.redirects.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Add Redirect</a>
</div>
<p style="color:#6b7fa3;margin:-6px 0 16px;font-size:0.9rem">301 = permanent (passes SEO value), 302 = temporary. Use these when a URL changes or a page is removed so old links don't 404.</p>
<div class="admin-table-wrapper">
    <table class="admin-table">
        <thead><tr><th>From</th><th>To</th><th>Type</th><th>Hits</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
            @forelse($redirects as $r)
            <tr>
                <td><code>{{ $r->from_path }}</code></td>
                <td><code>{{ \Illuminate\Support\Str::limit($r->to_url, 50) }}</code>@if($r->note)<br><small class="text-muted">{{ $r->note }}</small>@endif</td>
                <td><span class="badge {{ $r->status_code == 301 ? 'badge-yes' : 'badge-no' }}">{{ $r->status_code }}</span></td>
                <td>{{ $r->hits }}</td>
                <td>
                    <button class="toggle-btn {{ $r->is_active ? 'active' : 'inactive' }}" onclick="toggleStatus('{{ route('admin.redirects.toggle-status',$r->id) }}', this)">
                        {{ $r->is_active ? 'Active' : 'Inactive' }}
                    </button>
                </td>
                <td class="actions-cell">
                    <a href="{{ route('admin.redirects.edit', $r->id) }}" class="btn-sm btn-edit"><i class="fas fa-edit"></i></a>
                    <form action="{{ route('admin.redirects.destroy', $r->id) }}" method="POST" style="display:inline" onsubmit="return confirm('Delete this redirect?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn-sm btn-delete"><i class="fas fa-trash"></i></button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="text-center">No redirects yet. <a href="{{ route('admin.redirects.create') }}">Add one</a></td></tr>
            @endforelse
        </tbody>
    </table>
</div>
{{ $redirects->links('admin.partials.pagination') }}
@endsection
