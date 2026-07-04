@php
    $counts = app(\App\Services\PendingCountsService::class)->healthWorkerPending(auth()->user());
    $navClass = 'flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition';
    $active = $navClass . ' bg-white/15 text-white';
    $inactive = $navClass . ' text-blue-200 hover:bg-white/10 hover:text-white';
    $badge = 'ml-auto text-xs font-semibold px-2 py-0.5 rounded-full bg-amber-400 text-brand-900';
@endphp

<p class="px-3 pt-2 pb-1 text-xs font-semibold uppercase tracking-wider text-blue-300/70">Main</p>
<a href="{{ route('healthworker.dashboard') }}" class="{{ request()->routeIs('healthworker.dashboard') ? $active : $inactive }}">
    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
    Dashboard
</a>
<a href="{{ route('healthworker.appointments.index') }}" class="{{ request()->routeIs('healthworker.appointments.*') ? $active : $inactive }}">
    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
    Appointments
    @if($counts['appointments'] > 0)<span class="{{ $badge }}">{{ $counts['appointments'] }}</span>@endif
</a>

<p class="px-3 pt-4 pb-1 text-xs font-semibold uppercase tracking-wider text-blue-300/70">Citizen Health Records</p>
<a href="{{ route('healthworker.citizens.index') }}" class="{{ request()->routeIs('healthworker.citizens.*') ? $active : $inactive }}">
    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
    View Citizens
</a>
<a href="{{ route('healthworker.health-profiles.index') }}" class="{{ request()->routeIs('healthworker.health-profiles.*') ? $active : $inactive }}">
    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
    Health Profiles
</a>
<a href="{{ route('healthworker.pregnancy-validations.index') }}" class="{{ request()->routeIs('healthworker.pregnancy-validations.*') ? $active : $inactive }}">
    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
    Pregnancy Validations
    @if($counts['pregnancy'] > 0)<span class="{{ $badge }}">{{ $counts['pregnancy'] }}</span>@endif
</a>
<a href="{{ route('healthworker.vulnerable-sectors.index') }}" class="{{ request()->routeIs('healthworker.vulnerable-sectors.*') ? $active : $inactive }}">
    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
    Vulnerable Sectors
</a>

<p class="px-3 pt-4 pb-1 text-xs font-semibold uppercase tracking-wider text-blue-300/70">Services</p>
<a href="{{ route('healthworker.aid-distribution.index') }}" class="{{ request()->routeIs('healthworker.aid-distribution.*') ? $active : $inactive }}">
    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"/></svg>
    Aid Distribution
</a>
<a href="{{ route('healthworker.announcements.index') }}" class="{{ request()->routeIs('healthworker.announcements.*') ? $active : $inactive }}">
    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>
    Announcements
</a>
<a href="{{ route('healthworker.notifications.index') }}" class="{{ request()->routeIs('healthworker.notifications.*') ? $active : $inactive }}">
    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
    Notifications
</a>

<p class="px-3 pt-4 pb-1 text-xs font-semibold uppercase tracking-wider text-blue-300/70">Reports</p>
<a href="{{ route('healthworker.reports.index') }}" class="{{ request()->routeIs('healthworker.reports.*') ? $active : $inactive }}">
    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
    My Reports
</a>
<a href="{{ route('healthworker.statistics.index') }}" class="{{ request()->routeIs('healthworker.statistics.*') ? $active : $inactive }}">
    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"/></svg>
    Statistics
</a>
