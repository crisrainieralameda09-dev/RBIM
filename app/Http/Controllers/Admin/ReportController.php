<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\ScopesToBarangay;
use App\Http\Controllers\Controller;
use App\Models\AcUser;
use App\Models\AidDistribution;
use App\Models\CensusRecord;
use App\Models\DocumentRequest;
use App\Models\SummonsReport;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    use ScopesToBarangay;

    public function index()
    {
        return view('admin.reports.index');
    }

    public function generate(Request $request): StreamedResponse
    {
        $type = $request->validate(['type' => 'required|in:citizens,documents,summons,aid,census'])['type'];
        $user = $request->user();

        $filename = "rbim-{$type}-".now()->format('Y-m-d').'.csv';

        return response()->streamDownload(function () use ($type, $user) {
            $handle = fopen('php://output', 'w');

            match ($type) {
                'citizens' => $this->exportCitizens($handle, $user),
                'documents' => $this->exportDocuments($handle, $user),
                'summons' => $this->exportSummons($handle, $user),
                'aid' => $this->exportAid($handle, $user),
                'census' => $this->exportCensus($handle, $user),
            };

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv']);
    }

    private function exportCitizens($handle, $user): void
    {
        fputcsv($handle, ['Name', 'Email', 'Barangay', 'Status']);
        $q = AcUser::with('barangay')->whereHas('role', fn ($r) => $r->where('slug', 'resident'));
        $this->scopedQuery($q, $user);
        foreach ($q->cursor() as $row) {
            fputcsv($handle, [$row->name, $row->email, $row->barangay?->name, $row->status]);
        }
    }

    private function exportDocuments($handle, $user): void
    {
        fputcsv($handle, ['Type', 'Resident', 'Status', 'Date']);
        $q = DocumentRequest::with('user');
        $this->scopedQuery($q, $user);
        foreach ($q->cursor() as $row) {
            fputcsv($handle, [$row->document_type, $row->user?->name, $row->status, $row->created_at]);
        }
    }

    private function exportSummons($handle, $user): void
    {
        fputcsv($handle, ['Reference', 'Type', 'Status', 'Date']);
        $q = SummonsReport::query();
        $this->scopedQuery($q, $user);
        foreach ($q->cursor() as $row) {
            fputcsv($handle, [$row->reference_number, $row->report_type, $row->status, $row->created_at]);
        }
    }

    private function exportAid($handle, $user): void
    {
        fputcsv($handle, ['Type', 'Resident', 'Date', 'Quantity']);
        $q = AidDistribution::with('resident');
        $this->scopedQuery($q, $user);
        foreach ($q->cursor() as $row) {
            fputcsv($handle, [$row->aid_type, $row->resident?->name, $row->date_distributed, $row->quantity]);
        }
    }

    private function exportCensus($handle, $user): void
    {
        fputcsv($handle, ['House', 'Occupation', 'Education', 'Income', '4PS']);
        $q = CensusRecord::query();
        $this->scopedQuery($q, $user);
        foreach ($q->cursor() as $row) {
            fputcsv($handle, [$row->house_number, $row->occupation, $row->education_level, $row->monthly_income, $row->is_4ps ? 'Yes' : 'No']);
        }
    }
}
