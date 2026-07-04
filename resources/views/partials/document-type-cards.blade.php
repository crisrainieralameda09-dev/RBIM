@foreach(\App\Support\DocumentTypeRegistry::all() as $typeName => $meta)
<a href="{{ route('resident.documents.create', ['type' => $meta['slug']]) }}"
   class="group relative bg-white rounded-xl border border-slate-200 p-6 shadow-sm hover:shadow-md hover:border-brand-300 transition cursor-pointer flex flex-col min-h-[160px]">
    <div class="w-12 h-12 rounded-lg bg-brand-100 flex items-center justify-center text-brand-700 mb-4 group-hover:bg-brand-200 transition">
        @include('partials.document-type-icon', ['icon' => $meta['icon'] ?? 'clearance'])
    </div>
    <h3 class="font-semibold text-slate-900 text-base leading-snug">{{ $meta['card_label'] ?? $typeName }}</h3>
    <p class="text-sm text-slate-500 mt-1">Click to request document</p>
    <span class="absolute bottom-5 right-5 text-xs font-medium bg-amber-100 text-amber-800 px-2.5 py-1 rounded-full">Available</span>
</a>
@endforeach
