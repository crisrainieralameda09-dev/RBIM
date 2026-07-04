@props(['title' => 'Module'])

<div {{ $attributes->merge(['class' => 'bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden']) }}>
    @if(isset($header))
    <div class="px-6 py-4 border-b border-slate-100 flex flex-wrap items-center justify-between gap-3">
        {{ $header }}
    </div>
    @endif
    <div class="p-6">
        {{ $slot }}
    </div>
</div>
