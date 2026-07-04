@extends('layouts.app')
@section('title','Messenger')@section('page-title','Citizen Messenger')@section('sidebar')@include('partials.sidebar-admin')@endsection
@section('content')<div class="grid lg:grid-cols-3 gap-6"><x-module-card class="lg:col-span-2"><x-slot:header><h3 class="font-semibold">Messages</h3>
<form method="POST" action="{{ route('admin.messenger.mark-read') }}">@csrf<button class="text-sm text-brand-600">Mark all read</button></form></x-slot:header>
<div class="space-y-3 max-h-96 overflow-y-auto">@forelse($messages as $m)<div class="p-3 rounded-lg {{ $m->sender_role==='resident'?'bg-blue-50':'bg-slate-50' }}">
<p class="text-xs text-slate-500">{{ $m->sender?->name }} · {{ $m->created_at->diffForHumans() }}</p><p class="text-sm mt-1">{{ $m->message }}</p></div>@empty<p class="text-slate-400 text-center py-8">No messages.</p>@endforelse</div>{{ $messages->links() }}</x-module-card>
<x-module-card><x-slot:header><h3 class="font-semibold">Send Message</h3></x-slot:header>
<form method="POST" action="{{ route('admin.messenger.store') }}">@csrf<textarea name="message" rows="5" class="form-input mb-3" required></textarea><button class="btn-primary w-full">Send</button></form></x-module-card></div>@endsection
