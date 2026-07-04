@extends('layouts.app')
@section('title', 'Review Application')
@section('page-title', $application->first_name.' '.$application->last_name)
@section('page-subtitle', 'Application #'.$application->application_id.' — ATS '.$application->ats_score.'%')
@section('sidebar')@include('partials.sidebar-admin')@endsection
@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-white rounded-xl border p-6 shadow-sm">
            <h3 class="font-semibold mb-4">Applicant Information</h3>
            @include('partials.job-seeker-details', ['application' => $application])
        </div>
        @include('partials.ats-breakdown', ['application' => $application])
    </div>
    <div class="bg-white rounded-xl border p-6 shadow-sm h-fit">
        <h3 class="font-semibold mb-4">Process Application</h3>
        <form method="POST" action="{{ route('admin.job-seekers.update', $application) }}" class="space-y-4 text-sm">
            @csrf @method('PATCH')
            <div>
                <label class="text-slate-600">Status</label>
                <select name="status" class="w-full mt-1 rounded-lg border-slate-300">
                    @foreach(['pending','approved','rejected','completed'] as $s)
                    <option value="{{ $s }}" @selected($application->status === $s)>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="text-slate-600">Remarks</label>
                <textarea name="remarks" rows="4" class="w-full mt-1 rounded-lg border-slate-300">{{ $application->remarks }}</textarea>
            </div>
            <button class="w-full bg-brand-600 text-white py-2 rounded-lg font-medium">Update</button>
        </form>
    </div>
</div>
@endsection
