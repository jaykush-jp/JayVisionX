@extends('admin.layouts.app')
@section('title','Add Page SEO')
@section('content')
<div class="page-header-row">
    <h2>Add Page SEO</h2>
    <a href="{{ route('admin.seo.index') }}" class="btn btn-light"><i class="fas fa-arrow-left"></i> Back</a>
</div>
<form action="{{ route('admin.seo.store') }}" method="POST">
    @csrf
    @include('admin.seo._form')
    <div style="margin-top:20px">
        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save SEO Entry</button>
    </div>
</form>
@endsection
