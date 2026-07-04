@if($application->ats_score !== null)
<div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
    <h3 class="font-semibold text-slate-800 mb-4">ATS Assessment System</h3>
    <div class="flex flex-wrap items-center gap-4 mb-6">
        <div class="text-4xl font-bold text-brand-600">{{ $application->ats_score }}%</div>
        <div>
            <p class="text-sm text-slate-500">Recommendation</p>
            <p class="font-semibold text-slate-800">{{ $application->ats_recommendation }}</p>
        </div>
    </div>
    @if($application->ats_breakdown)
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
        @foreach($application->ats_breakdown as $key => $item)
        <div class="bg-slate-50 rounded-lg p-4 border border-slate-100">
            <p class="text-xs text-slate-500 uppercase tracking-wide capitalize">{{ $key }}</p>
            <p class="text-xl font-bold text-slate-800 mt-1">{{ $item['score'] }}%</p>
            <p class="text-xs text-slate-400">Weight: {{ $item['weight'] }}</p>
            <div class="mt-2 h-1.5 bg-slate-200 rounded-full overflow-hidden">
                <div class="h-full bg-brand-500 rounded-full" style="width: {{ $item['score'] }}%"></div>
            </div>
        </div>
        @endforeach
    </div>
    @endif
</div>
@endif
