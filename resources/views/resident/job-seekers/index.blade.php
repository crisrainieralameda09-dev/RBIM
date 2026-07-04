@extends('layouts.app')
@section('title', 'First Time Job Seeker')
@section('page-title', 'First Time Job Seeker')
@section('page-subtitle', 'Your applications with ATS scoring')
@section('sidebar')@include('partials.sidebar-resident')@endsection
@section('header-actions')
<a href="{{ route('resident.job-seekers.create') }}" class="bg-brand-600 text-white text-sm px-4 py-2 rounded-lg hover:bg-brand-700">New Application</a>
@endsection
@section('content')
<div class="bg-white rounded-xl border shadow-sm overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-slate-600">
            <tr>
                <th class="px-6 py-3 text-left">Ref. No.</th>
                <th class="px-6 py-3 text-left">Applicant</th>
                <th class="px-6 py-3 text-left">Education</th>
                <th class="px-6 py-3 text-left">ATS Score</th>
                <th class="px-6 py-3 text-left">Status</th>
                <th class="px-6 py-3 text-left">Applied</th>
                <th></th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @forelse($applications as $app)
            <tr class="hover:bg-slate-50">
                <td class="px-6 py-3 font-mono text-xs text-slate-500">{{ $app->reference_number }}</td>
                <td class="px-6 py-3 font-medium">{{ $app->fullName() }}</td>
                <td class="px-6 py-3">{{ $app->education_level }}</td>
                <td class="px-6 py-3">
                    <span class="font-semibold text-brand-600">{{ $app->ats_score }}%</span>
                    <span class="text-xs text-slate-500 block">{{ $app->ats_recommendation }}</span>
                </td>
                <td class="px-6 py-3">{{ ucfirst($app->status) }}</td>
                <td class="px-6 py-3 text-slate-500">{{ $app->applied_at?->format('M d, Y') }}</td>
                <td class="px-6 py-3 text-right"><a href="{{ route('resident.job-seekers.show', $app) }}" class="text-brand-600">View</a></td>
            </tr>
            @empty
            <tr><td colspan="7" class="px-6 py-12 text-center text-slate-400">No applications yet. Submit your first application to get an ATS score.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-6 py-4">{{ $applications->links() }}</div>
</div>
@endsection
