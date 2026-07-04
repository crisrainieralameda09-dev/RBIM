@extends('layouts.app')
@section('title', 'File Report')
@section('page-title', 'File a Summons / Complaint')
@section('sidebar')@include('partials.sidebar-resident')@endsection
@section('content')
<form method="POST" action="{{ route('resident.summons.store') }}" class="max-w-2xl bg-white rounded-xl border p-6 shadow-sm space-y-4 text-sm">
    @csrf
    <div><label class="font-medium">Report Type</label>
        <select name="report_type" required class="w-full mt-1 rounded-lg border-slate-300">
            @foreach(['Summon','Mediation Request','Noise Complaint','Property Dispute','Neighbor Dispute','Harassment','Other Concern'] as $t)
            <option>{{ $t }}</option>@endforeach
        </select>
    </div>
    <div><label class="font-medium">Incident Date</label><input type="date" name="incident_date" required class="w-full mt-1 rounded-lg border-slate-300"></div>
    <div><label class="font-medium">Description</label><textarea name="description" rows="4" required class="w-full mt-1 rounded-lg border-slate-300"></textarea></div>
    <div><label class="font-medium">Respondent Name</label><input name="respondent_name" class="w-full mt-1 rounded-lg border-slate-300"></div>
    <div><label class="font-medium">Urgency</label>
        <select name="urgency" class="w-full mt-1 rounded-lg border-slate-300">
            <option value="low">Low</option><option value="medium" selected>Medium</option><option value="high">High</option><option value="critical">Critical</option>
        </select>
    </div>
    <button class="bg-brand-600 text-white px-6 py-2.5 rounded-lg font-medium">Submit Report</button>
</form>
@endsection
