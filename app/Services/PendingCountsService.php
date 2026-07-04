<?php

namespace App\Services;

use App\Models\AcUser;
use App\Models\Appointment;
use App\Models\BarangayChatMessage;
use App\Models\DocumentRequest;
use App\Models\JobSeekerApplication;
use App\Models\PwdVerificationRequest;
use App\Models\SummonsReport;

class PendingCountsService
{
    public function __construct(private BarangayScopeService $scope) {}

    public function adminCounts(AcUser $user): array
    {
        $documents = DocumentRequest::query();
        $summons = SummonsReport::query();
        $jobSeekers = JobSeekerApplication::query();
        $pwd = PwdVerificationRequest::query();
        $chat = BarangayChatMessage::query();

        $this->scope->scopeForUser($documents, $user);
        $this->scope->scopeForUser($summons, $user);
        $this->scope->scopeForUser($jobSeekers, $user);
        $this->scope->scopeForUser($pwd, $user);
        $this->scope->scopeForUser($chat, $user, 'barangay_id');

        $documentsPending = (clone $documents)->where('status', 'pending')->count();
        $summonsPending = (clone $summons)->whereIn('status', ['new', 'for_mediation', 'pending'])->count();
        $ftjsPending = (clone $jobSeekers)->where('status', 'pending')->count();
        $pwdPending = (clone $pwd)->where('status', 'pending')->count();
        $chatUnread = (clone $chat)->where('sender_role', 'resident')->where('is_read', false)->count();

        return [
            'documents' => $documentsPending,
            'summons' => $summonsPending,
            'ftjs' => $ftjsPending,
            'pwd' => $pwdPending,
            'chat' => $chatUnread,
            'total' => $documentsPending + $summonsPending + $ftjsPending + $pwdPending,
        ];
    }

    public function residentUnread(AcUser $user): int
    {
        return $user->appNotifications()->where('is_read', false)->count();
    }

    public function healthWorkerPending(AcUser $user): array
    {
        $pregnancy = \App\Models\PregnancyValidation::query()
            ->where('barangay_id', $user->barangay_id)
            ->where('status', 'pending')
            ->count();

        $appointments = Appointment::query()
            ->where('healthworker_id', $user->user_id)
            ->where('status', 'pending')
            ->count();

        return [
            'pregnancy' => $pregnancy,
            'appointments' => $appointments,
        ];
    }
}
