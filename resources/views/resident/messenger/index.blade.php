@extends('layouts.app')

@section('title', 'Messenger')
@section('page-title', 'Barangay Messenger')
@section('page-subtitle', 'Chat with your barangay office')

@section('sidebar')
    @include('partials.sidebar-resident')
@endsection

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-1 bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
        <h3 class="font-semibold text-slate-800 mb-4">Send Message</h3>
        <form method="POST" action="{{ route('resident.messenger.store') }}" class="space-y-3">
            @csrf
            <textarea name="message" rows="5" required maxlength="2000" placeholder="Type your message to the barangay office..." class="w-full rounded-lg border-slate-300 text-sm"></textarea>
            <button type="submit" class="w-full bg-brand-600 text-white py-2 rounded-lg hover:bg-brand-700 text-sm">Send Message</button>
        </form>
    </div>

    <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 shadow-sm">
        <div class="px-6 py-4 border-b border-slate-100 font-semibold text-slate-800">Conversation</div>
        <div class="divide-y divide-slate-100 max-h-[32rem] overflow-y-auto">
            @forelse($messages->getCollection()->sortBy('created_at') as $msg)
            <div class="px-6 py-4 {{ $msg->sender_id === auth()->id() ? 'bg-brand-50/30' : '' }}">
                <div class="flex justify-between items-start gap-2 mb-1">
                    <span class="text-xs font-medium text-slate-700">{{ $msg->sender?->name ?? ucfirst($msg->sender_role) }}</span>
                    <span class="text-xs text-slate-400">{{ $msg->created_at?->format('M d, g:i A') }}</span>
                </div>
                <p class="text-sm text-slate-600">{{ $msg->message }}</p>
            </div>
            @empty
            <p class="px-6 py-12 text-center text-slate-400 text-sm">No messages yet. Start a conversation above.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
