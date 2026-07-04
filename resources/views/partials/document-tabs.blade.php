@php
    $prefix = $prefix ?? 'resident';
    $activeSlug = $activeSlug ?? request('tab', \App\Support\DocumentTypeRegistry::slug(\App\Support\DocumentTypeRegistry::names()[0] ?? ''));
    $createMode = $createMode ?? false;
    $listMode = $listMode ?? false;
    $queryParams = request()->only(['status', 'barangay_id']);
@endphp
<div class="border-b border-slate-200 mb-6 overflow-x-auto">
    <nav class="flex gap-1 min-w-max" aria-label="Document types">
        @foreach(\App\Support\DocumentTypeRegistry::all() as $typeName => $meta)
        @php
            $href = $createMode
                ? route($prefix . '.documents.create', ['type' => $meta['slug']])
                : ($listMode
                    ? route($prefix . '.documents.my-requests', array_merge(['tab' => $meta['slug']], $queryParams))
                    : route($prefix . '.documents.index', array_merge(['tab' => $meta['slug']], $queryParams)));
        @endphp
        <a href="{{ $href }}"
           class="px-4 py-3 text-sm font-medium whitespace-nowrap border-b-2 transition {{ $activeSlug === $meta['slug'] ? 'border-brand-600 text-brand-600' : 'border-transparent text-slate-500 hover:text-slate-800 hover:border-slate-300' }}">
            {{ $meta['card_label'] ?? $typeName }}
            @if(isset($counts[$typeName]))
            <span class="ml-1 text-xs px-1.5 py-0.5 rounded-full {{ $activeSlug === $meta['slug'] ? 'bg-brand-100 text-brand-700' : 'bg-slate-100 text-slate-600' }}">{{ $counts[$typeName] }}</span>
            @endif
        </a>
        @endforeach
    </nav>
</div>
