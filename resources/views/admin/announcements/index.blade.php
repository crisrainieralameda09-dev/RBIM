@extends('layouts.app')
@section('title','Announcements')@section('page-title','Public Announcements')@section('sidebar')@include('partials.sidebar-admin')@endsection
@section('content')<x-module-card><x-slot:header><h3 class="font-semibold">Announcements</h3></x-slot:header>
<form method="POST" action="{{ route('admin.announcements.store') }}" enctype="multipart/form-data" class="grid md:grid-cols-2 gap-3 mb-6 p-4 bg-slate-50 rounded-lg">@csrf
<input name="title" placeholder="Title" class="form-input" required><select name="category" class="form-input"><option value="general">General</option><option value="health">Health</option><option value="calamity">Calamity</option><option value="event">Event</option><option value="urgent">Urgent</option></select>
<textarea name="content" placeholder="Content" class="form-input md:col-span-2" rows="3" required></textarea>
<select name="target_audience" class="form-input"><option value="all">All</option><option value="citizens">Citizens</option><option value="staff">Staff</option></select>
<input type="file" name="image" class="form-input"><button class="btn-primary md:col-span-2">Publish</button></form>
<div class="space-y-4">@forelse($announcements as $a)<div class="border border-slate-200 rounded-lg p-4"><div class="flex justify-between"><h4 class="font-semibold">{{ $a->title }}</h4>
<form method="POST" action="{{ route('admin.announcements.destroy',$a) }}">@csrf @method('DELETE')<button class="text-red-600 text-sm">Delete</button></form></div>
<p class="text-sm text-slate-600 mt-2">{{ Str::limit($a->content,200) }}</p><p class="text-xs text-slate-400 mt-2">{{ $a->category }} · {{ $a->posted_at?->format('M d, Y') }}</p></div>@empty<p class="text-slate-400 text-center py-8">No announcements.</p>@endforelse</div>
{{ $announcements->links() }}</x-module-card>@endsection
