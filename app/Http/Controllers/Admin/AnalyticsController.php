<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\ScopesToBarangay;
use App\Http\Controllers\Controller;
use App\Models\AcUser;
use App\Models\AidDistribution;
use App\Models\Announcement;
use App\Models\CensusRecord;
use App\Models\DocumentRequest;
use App\Models\JobSeekerApplication;
use App\Models\SummonsReport;
use Illuminate\Http\Request;

class AnalyticsController extends Controller
{
    use ScopesToBarangay;

    public function index(Request $request)
    {
        $user = $request->user();

        $stats = [
            'residents' => $this->countScoped(AcUser::whereHas('role', fn ($q) => $q->where('slug', 'resident')), $user),
            'documents' => $this->countScoped(DocumentRequest::query(), $user),
            'summons' => $this->countScoped(SummonsReport::query(), $user),
            'job_seekers' => $this->countScoped(JobSeekerApplication::query(), $user),
            'announcements' => $this->countScoped(Announcement::query(), $user),
            'aid' => $this->countScoped(AidDistribution::query(), $user),
            'census' => $this->countScoped(CensusRecord::query(), $user),
        ];

        return view('admin.analytics.index', compact('stats'));
    }

    private function countScoped($query, $user): int
    {
        if ($query instanceof \Illuminate\Database\Eloquent\Builder) {
            $this->scopedQuery($query, $user);

            return $query->count();
        }

        $this->scopedQuery($query, $user);

        return $query->count();
    }
}
