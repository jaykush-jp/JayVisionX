@extends('admin.layouts.app')
@section('title', 'Manage Industries')
@section('content')
<div class="page-header-row">
    <h2>Industries We Serve <span class="count-badge">{{ $industries->total() }}</span></h2>
    <a href="{{ route('admin.industries.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Add Industry</a>
</div>
<div class="admin-table-wrapper">
    <table class="admin-table">
        <thead><tr><th>Sr. No.</th><th>Icon</th><th>Name</th><th>Status</th><th>Home</th><th>Order</th><th>Actions</th></tr></thead>
        <tbody>
            @forelse($industries as $i)
            <tr>
                <td>{{ $industries->firstItem() + $loop->index }}</td>
                <td>
                    @if($i->image)
                    <img src="{{ $i->image_url }}" alt="{{ $i->name }}" style="width:48px;height:48px;object-fit:cover;border-radius:8px;display:block">
                    @else
                    <span style="display:inline-flex;align-items:center;justify-content:center;width:48px;height:48px;border-radius:8px;background:#eef3fb;color:var(--primary)"><i class="{{ $i->icon ?: 'fas fa-building' }}" style="font-size:1.2rem"></i></span>
                    @endif
                </td>
                <td><strong>{{ $i->name }}</strong><br><small class="text-muted">{{ $i->slug }}</small></td>
                <td>
                    <button class="toggle-btn {{ $i->is_active ? 'active' : 'inactive' }}" onclick="toggleStatus('{{ route('admin.industries.toggle-status',$i->id) }}', this)">
                        {{ $i->is_active ? 'Active' : 'Inactive' }}
                    </button>
                </td>
                <td>@if($i->show_on_home)<span class="badge badge-yes">Yes</span>@else<span class="badge badge-no">No</span>@endif</td>
                <td>{{ $i->sort_order }}</td>
                <td class="actions-cell">
                    <a href="{{ route('admin.industries.edit', $i->id) }}" class="btn-sm btn-edit"><i class="fas fa-edit"></i></a>
                    <form action="{{ route('admin.industries.destroy', $i->id) }}" method="POST" style="display:inline" onsubmit="return confirm('Delete this industry?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn-sm btn-delete"><i class="fas fa-trash"></i></button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="7" class="text-center">No industries yet. <a href="{{ route('admin.industries.create') }}">Add one</a></td></tr>
            @endforelse
        </tbody>
    </table>
</div>
{{ $industries->links('admin.partials.pagination') }}
@endsection
