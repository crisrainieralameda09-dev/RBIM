@extends('layouts.app')

@section('title', 'Notifications')
@section('page-title', 'Notifications')
@section('page-subtitle', 'Your health worker alerts')

@section('sidebar')
    @include('partials.sidebar-healthworker')
@endsection

@section('content')
<div class="bg-white rounded-xl border border-slate-200 shadow-sm divide-y divide-slate-100">
    @forelse($notifications as $notification)
    <div class="px-6 py-4 {{ $notification->is_read ? '' : 'bg-brand-50/50' }}">
        <div class="flex justify-between items-start gap-4">
            <div>
                <p class="font-medium text-slate-800">{{ $notification->title ?? ucfirst($notification->type) }}</p>
                <p class="text-sm text-slate-600 mt-1">{{ $notification->message }}</p>
                @if($notification->link)
                <a href="{{ $notification->link }}" class="text-xs text-brand-600 hover:underline mt-2 inline-block">View details</a>
                @endif
            </div>
            <span class="text-xs text-slate-400 shrink-0">{{ $notification->created_at?->diffForHumans() }}</span>
        </div>
    </div>
    @empty
    <p class="px-6 py-12 text-center text-slate-400">No notifications.</p>
    @endforelse
</div>
@if($notifications->hasPages())
<div class="mt-4">{{ $notifications->links() }}</div>
@endif
@endsection
