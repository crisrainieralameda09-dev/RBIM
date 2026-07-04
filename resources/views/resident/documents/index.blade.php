@extends('layouts.app')

@section('title', 'Request Documents')
@section('page-title', 'Request Documents')
@section('page-subtitle', 'Choose a document to request')

@section('sidebar')
    @include('partials.sidebar-resident')
@endsection

@section('content')
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
    @include('partials.document-type-cards')
</div>
@endsection
