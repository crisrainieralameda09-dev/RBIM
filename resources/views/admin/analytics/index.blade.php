@extends('layouts.app')
@section('title','Analytics')@section('page-title','Analytics Dashboard')@section('sidebar')@include('partials.sidebar-admin')@endsection
@section('content')<div class="grid grid-cols-2 md:grid-cols-4 gap-4">
@foreach($stats as $label=>$value)<div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm"><p class="text-sm text-slate-500 capitalize">{{ str_replace('_',' ',$label) }}</p><p class="text-3xl font-bold text-brand-700 mt-1">{{ $value }}</p></div>@endforeach
</div>@endsection
