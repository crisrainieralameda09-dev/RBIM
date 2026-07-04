@extends('layouts.app')
@section('title', 'Job Seekers')
@section('page-title', 'First Time Job Seeker')
@section('page-subtitle', 'Review applications with ATS scores from your barangay residents')
@section('sidebar')@include('partials.sidebar-admin')@endsection
@section('content')
<div class="bg-white rounded-xl border shadow-sm overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-slate-600">
            <tr>
                <th class="px-6 py-3 text-left">Ref. No.</th>
                <th class="px-6 py-3 text-left">Applicant</th>
                <th class="px-6 py-3 text-left">Barangay</th>
                <th class="px-6 py-3 text-left">Education</th>
                <th class="px-6 py-3 text-left">ATS Score</th>
                <th class="px-6 py-3 text-left">Recommendation</th>
                <th class="px-6 py-3 text-left">Status</th>
                <th></th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @forelse($applications as $app)
            <tr class="hover:bg-slate-50">
                <td class="px-6 py-3 font-mono text-xs">{{ $app->reference_number }}</td>
                <td class="px-6 py-3 font-medium">{{ $app->fullName() }}</td>
                <td class="px-6 py-3">{{ $app->barangay?->name }}</td>
                <td class="px-6 py-3">{{ $app->education_level }}</td>
                <td class="px-6 py-3 font-bold text-brand-600">{{ $app->ats_score }}%</td>
                <td class="px-6 py-3 text-xs">{{ $app->ats_recommendation }}</td>
                <td class="px-6 py-3">{{ ucfirst($app->status) }}</td>
                <td class="px-6 py-3 text-right"><a href="{{ route('admin.job-seekers.show', $app) }}" class="text-brand-600">Review</a></td>
            </tr>
            @empty
            <tr><td colspan="8" class="px-6 py-12 text-center text-slate-400">No job seeker applications from your barangay yet.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-6 py-4">{{ $applications->links() }}</div>
</div>
@endsection
