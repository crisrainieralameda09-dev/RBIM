@extends('layouts.guest')

@section('title', 'Login')

@section('content')
<div class="bg-white rounded-2xl shadow-2xl shadow-black/20 p-8">
    <h2 class="text-xl font-semibold text-slate-800 mb-1">Welcome back</h2>
    <p class="text-slate-500 text-sm mb-6">Bago City, Negros Occidental — Barangay E-Services</p>

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf
        <div>
            <label for="login" class="block text-sm font-medium text-slate-700 mb-1.5">Email or Username</label>
            <input type="text" name="login" id="login" value="{{ old('login') }}" required autofocus
                class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-slate-800 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 outline-none transition"
                placeholder="e.g. poblacionadmin">
        </div>
        <div>
            <label for="password" class="block text-sm font-medium text-slate-700 mb-1.5">Password</label>
            <input type="password" name="password" id="password" required
                class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-slate-800 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 outline-none transition"
                placeholder="••••••••">
        </div>
        <label class="flex items-center gap-2 text-sm text-slate-600">
            <input type="checkbox" name="remember" class="rounded border-slate-300 text-brand-600 focus:ring-brand-500">
            Remember me
        </label>
        <button type="submit" class="w-full bg-brand-600 hover:bg-brand-700 text-white font-semibold py-2.5 rounded-lg transition shadow-lg shadow-brand-600/25">
            Sign In
        </button>
    </form>
</div>
@endsection
