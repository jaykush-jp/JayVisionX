@extends('admin.layouts.app')
@section('title','Edit Page SEO')
@section('content')
<div class="page-header-row">
    <h2>Edit SEO — <code>{{ $entry->url_path }}</code></h2>
    <a href="{{ route('admin.seo.index') }}" class="btn btn-light"><i class="fas fa-arrow-left"></i> Back</a>
</div>
<form action="{{ route('admin.seo.update', $entry->id) }}" method="POST">
    @csrf @method('PUT')
    @include('admin.seo._form')
    <div style="margin-top:20px">
        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update SEO Entry</button>
        <small class="text-muted" style="margin-left:10px">Last updated: {{ $entry->updated_at?->diffForHumans() }}</small>
    </div>
</form>
@endsection
