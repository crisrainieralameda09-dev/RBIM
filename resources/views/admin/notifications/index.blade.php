@extends('layouts.app')
@section('title','Notifications')@section('page-title','Notifications')@section('sidebar')@include('partials.sidebar-admin')@endsection
@section('content')<x-module-card><x-slot:header><h3 class="font-semibold">Notifications</h3></x-slot:header>
<form method="POST" action="{{ route('admin.notifications.store') }}" class="grid md:grid-cols-3 gap-3 mb-6 p-4 bg-slate-50 rounded-lg">@csrf
<input name="user_id" placeholder="User ID" class="form-input" required><input name="title" placeholder="Title" class="form-input"><textarea name="message" placeholder="Message" class="form-input" required></textarea>
<button class="btn-primary md:col-span-3">Send</button></form>
<table class="data-table"><thead><tr><th>User</th><th>Message</th><th>Read</th><th>Date</th></tr></thead><tbody>
@forelse($notifications as $n)<tr><td>{{ $n->user?->name }}</td><td>{{ Str::limit($n->message,60) }}</td><td>{{ $n->is_read?'Yes':'No' }}</td><td>{{ $n->created_at->format('M d, Y') }}</td></tr>@empty<tr><td colspan="4" class="text-center py-8 text-slate-400">None.</td></tr>@endforelse
</tbody></table>{{ $notifications->links() }}</x-module-card>@endsection
