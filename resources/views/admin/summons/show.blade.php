@extends('layouts.app')
@section('title', 'Summons Report')
@section('page-title', $report->report_type)
@section('page-subtitle', $report->reference_number)
@section('sidebar')@include('partials.sidebar-admin')@endsection
@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 p-6 shadow-sm space-y-4 text-sm">
        <dl class="grid grid-cols-2 gap-4">
            <div><dt class="text-slate-500">Complainant</dt><dd class="font-medium">{{ $report->complainant_name }}</dd></div>
            <div><dt class="text-slate-500">Respondent</dt><dd class="font-medium">{{ $report->respondent_name ?? 'N/A' }}</dd></div>
            <div><dt class="text-slate-500">Incident Date</dt><dd>{{ $report->incident_date?->format('M d, Y') }}</dd></div>
            <div><dt class="text-slate-500">Barangay</dt><dd>{{ $report->barangay?->name }}</dd></div>
            <div class="col-span-2"><dt class="text-slate-500">Description</dt><dd class="mt-1 text-slate-800">{{ $report->description }}</dd></div>
        </dl>
    </div>
    <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
        <form method="POST" action="{{ route('admin.summons.update', $report) }}" class="space-y-4 text-sm">
            @csrf @method('PATCH')
            <div><label class="text-slate-600">Status</label>
                <select name="status" class="w-full rounded-lg border-slate-300 mt-1">
                    @foreach(['new','for_mediation','summons_issued','mediation_scheduled','hearing_scheduled','under_mediation','settled','resolved','closed','dismissed'] as $s)
                    <option value="{{ $s }}" @selected($report->status===$s)>{{ ucfirst(str_replace('_',' ',$s)) }}</option>
                    @endforeach
                </select>
            </div>
            <div><label class="text-slate-600">Urgency</label>
                <select name="urgency" class="w-full rounded-lg border-slate-300 mt-1">
                    @foreach(['low','medium','high','critical'] as $u)<option value="{{ $u }}" @selected($report->urgency===$u)>{{ ucfirst($u) }}</option>@endforeach
                </select>
            </div>
            <div><label class="text-slate-600">Case Number</label><input name="barangay_case_number" value="{{ $report->barangay_case_number }}" class="w-full rounded-lg border-slate-300 mt-1"></div>
            <div><label class="text-slate-600">Case Notes</label><textarea name="case_notes" rows="3" class="w-full rounded-lg border-slate-300 mt-1">{{ $report->case_notes }}</textarea></div>
            <button class="w-full bg-brand-600 text-white py-2 rounded-lg font-medium">Update Report</button>
        </form>
    </div>
</div>
@endsection
