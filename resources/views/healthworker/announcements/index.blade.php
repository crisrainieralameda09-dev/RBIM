@extends('layouts.app')

@section('title', 'Announcements')
@section('page-title', 'Public Announcements')
@section('page-subtitle', 'Barangay announcements (read only)')

@section('sidebar')
    @include('partials.sidebar-healthworker')
@endsection

@section('content')
<div class="space-y-4">
    @forelse($announcements as $announcement)
    <article class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
        <div class="flex justify-between items-start gap-4 mb-2">
            <h3 class="font-semibold text-slate-800">{{ $announcement->title }}</h3>
            <span class="text-xs text-slate-500 shrink-0">{{ $announcement->posted_at?->format('M d, Y') }}</span>
        </div>
        <p class="text-xs text-brand-600 mb-3">{{ ucfirst($announcement->category ?? 'general') }} &middot; {{ ucfirst($announcement->target_audience ?? 'all') }}</p>
        <div class="text-sm text-slate-600 whitespace-pre-line">{{ $announcement->content }}</div>
    </article>
    @empty
    <div class="bg-white rounded-xl border border-slate-200 p-12 text-center text-slate-400">No announcements posted.</div>
    @endforelse
</div>
@if($announcements->hasPages())
<div class="mt-4">{{ $announcements->links() }}</div>
@endif
@endsection
