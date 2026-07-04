<?php

use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\AidDistributionController;
use App\Http\Controllers\Admin\AnalyticsController;
use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\AppointmentController;
use App\Http\Controllers\Admin\BarangayOfficialController;
use App\Http\Controllers\Admin\CensusController;
use App\Http\Controllers\Admin\CitizenController;
use App\Http\Controllers\Admin\JobPostingController;
use App\Http\Controllers\Admin\MessengerController;
use App\Http\Controllers\Admin\NotificationController;
use App\Http\Controllers\Admin\PwdVerificationController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\Admin\VulnerableSectorController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\DocumentRequestController as AdminDocumentController;
use App\Http\Controllers\Admin\RecordTransferController as AdminTransferController;
use App\Http\Controllers\Admin\SummonsReportController as AdminSummonsController;
use App\Http\Controllers\Resident\DashboardController as ResidentDashboardController;
use App\Http\Controllers\Resident\DocumentRequestController as ResidentDocumentController;
use App\Http\Controllers\Resident\RecordTransferController as ResidentTransferController;
use App\Http\Controllers\Resident\SummonsReportController as ResidentSummonsController;
use App\Http\Controllers\Admin\JobSeekerController as AdminJobSeekerController;
use App\Http\Controllers\Resident\JobSeekerController as ResidentJobSeekerController;
use App\Http\Controllers\HealthWorker\DashboardController as HealthWorkerDashboardController;
use App\Http\Controllers\HealthWorker\AppointmentController as HealthWorkerAppointmentController;
use App\Http\Controllers\HealthWorker\CitizenController as HealthWorkerCitizenController;
use App\Http\Controllers\HealthWorker\HealthProfileController as HealthWorkerHealthProfileController;
use App\Http\Controllers\HealthWorker\PregnancyValidationController as HealthWorkerPregnancyValidationController;
use App\Http\Controllers\HealthWorker\VulnerableSectorController as HealthWorkerVulnerableSectorController;
use App\Http\Controllers\HealthWorker\AidDistributionController as HealthWorkerAidDistributionController;
use App\Http\Controllers\HealthWorker\AnnouncementController as HealthWorkerAnnouncementController;
use App\Http\Controllers\HealthWorker\NotificationController as HealthWorkerNotificationController;
use App\Http\Controllers\HealthWorker\ReportController as HealthWorkerReportController;
use App\Http\Controllers\HealthWorker\StatisticsController as HealthWorkerStatisticsController;
use App\Http\Controllers\Resident\AppointmentController as ResidentAppointmentController;
use App\Http\Controllers\Resident\AidReceivedController as ResidentAidReceivedController;
use App\Http\Controllers\Resident\AnnouncementController as ResidentAnnouncementController;
use App\Http\Controllers\Resident\NotificationController as ResidentNotificationController;
use App\Http\Controllers\Resident\HouseholdController as ResidentHouseholdController;
use App\Http\Controllers\Resident\PwdRequestController as ResidentPwdRequestController;
use App\Http\Controllers\Resident\MessengerController as ResidentMessengerController;
use App\Http\Controllers\Resident\JobPostingController as ResidentJobPostingController;
use App\Http\Controllers\Resident\ProfileController as ResidentProfileController;
use App\Http\Controllers\Resident\SettingsController as ResidentSettingsController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::prefix('admin')->middleware(['auth', 'admin'])->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::get('/documents', [AdminDocumentController::class, 'index'])->name('documents.index');
    Route::get('/documents/{document:request_id}', [AdminDocumentController::class, 'show'])->name('documents.show');
    Route::patch('/documents/{document:request_id}', [AdminDocumentController::class, 'update'])->name('documents.update');
    Route::get('/documents/{document:request_id}/print', [AdminDocumentController::class, 'printPreview'])->name('documents.print');
    Route::get('/documents/{document:request_id}/certificate', [AdminDocumentController::class, 'downloadCertificate'])->name('documents.certificate');
    Route::post('/documents/{document:request_id}/mark-printed', [AdminDocumentController::class, 'markPrinted'])->name('documents.mark-printed');

    Route::get('/job-seekers', [AdminJobSeekerController::class, 'index'])->name('job-seekers.index');
    Route::get('/job-seekers/{jobSeeker:application_id}', [AdminJobSeekerController::class, 'show'])->name('job-seekers.show');
    Route::patch('/job-seekers/{jobSeeker:application_id}', [AdminJobSeekerController::class, 'update'])->name('job-seekers.update');

    Route::get('/summons', [AdminSummonsController::class, 'index'])->name('summons.index');
    Route::get('/summons/{summon:report_id}', [AdminSummonsController::class, 'show'])->name('summons.show');
    Route::patch('/summons/{summon:report_id}', [AdminSummonsController::class, 'update'])->name('summons.update');

    Route::get('/transfers', [AdminTransferController::class, 'index'])->name('transfers.index');
    Route::get('/transfers/{transfer:transfer_id}', [AdminTransferController::class, 'show'])->name('transfers.show');
    Route::patch('/transfers/{transfer:transfer_id}', [AdminTransferController::class, 'update'])->name('transfers.update');

    Route::get('/residents/{resident:user_id}', [AdminTransferController::class, 'residentHistory'])->name('residents.show');

    Route::get('/citizens', [CitizenController::class, 'index'])->name('citizens.index');
    Route::get('/citizens/{citizen:user_id}', [CitizenController::class, 'show'])->name('citizens.show');
    Route::post('/citizens', [CitizenController::class, 'store'])->name('citizens.store');

    Route::get('/vulnerable-sectors', [VulnerableSectorController::class, 'index'])->name('vulnerable-sectors.index');
    Route::get('/census', [CensusController::class, 'index'])->name('census.index');
    Route::post('/census', [CensusController::class, 'store'])->name('census.store');

    Route::get('/pwd-verification', [PwdVerificationController::class, 'index'])->name('pwd-verification.index');
    Route::patch('/pwd-verification/{pwd:request_id}', [PwdVerificationController::class, 'update'])->name('pwd-verification.update');

    Route::get('/announcements', [AnnouncementController::class, 'index'])->name('announcements.index');
    Route::post('/announcements', [AnnouncementController::class, 'store'])->name('announcements.store');
    Route::delete('/announcements/{announcement:announcement_id}', [AnnouncementController::class, 'destroy'])->name('announcements.destroy');

    Route::get('/aid-distribution', [AidDistributionController::class, 'index'])->name('aid-distribution.index');
    Route::post('/aid-distribution', [AidDistributionController::class, 'store'])->name('aid-distribution.store');
    Route::delete('/aid-distribution/{aid:aid_id}', [AidDistributionController::class, 'destroy'])->name('aid-distribution.destroy');

    Route::get('/messenger', [MessengerController::class, 'index'])->name('messenger.index');
    Route::post('/messenger', [MessengerController::class, 'store'])->name('messenger.store');
    Route::post('/messenger/mark-read', [MessengerController::class, 'markRead'])->name('messenger.mark-read');

    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications', [NotificationController::class, 'store'])->name('notifications.store');

    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::post('/reports/generate', [ReportController::class, 'generate'])->name('reports.generate');

    Route::get('/analytics', [AnalyticsController::class, 'index'])->name('analytics.index');

    Route::get('/officials', [BarangayOfficialController::class, 'index'])->name('officials.index');
    Route::post('/officials', [BarangayOfficialController::class, 'store'])->name('officials.store');
    Route::delete('/officials/{official:official_id}', [BarangayOfficialController::class, 'destroy'])->name('officials.destroy');

    Route::get('/users', [UserManagementController::class, 'index'])->name('users.index');
    Route::post('/users', [UserManagementController::class, 'store'])->name('users.store');
    Route::delete('/users/{staff:user_id}', [UserManagementController::class, 'destroy'])->name('users.destroy');

    Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index');

    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::patch('/settings', [SettingsController::class, 'update'])->name('settings.update');
    Route::patch('/settings/password', [SettingsController::class, 'updatePassword'])->name('settings.update-password');

    Route::get('/appointments', [AppointmentController::class, 'index'])->name('appointments.index');
    Route::post('/appointments/slots', [AppointmentController::class, 'storeSlot'])->name('appointments.slots.store');
    Route::patch('/appointments/{appointment:appointment_id}', [AppointmentController::class, 'updateStatus'])->name('appointments.update');

    Route::get('/job-postings', [JobPostingController::class, 'index'])->name('job-postings.index');
    Route::post('/job-postings', [JobPostingController::class, 'store'])->name('job-postings.store');
    Route::delete('/job-postings/{job:job_id}', [JobPostingController::class, 'destroy'])->name('job-postings.destroy');
});

Route::prefix('resident')->middleware(['auth', 'resident'])->name('resident.')->group(function () {
    Route::get('/dashboard', [ResidentDashboardController::class, 'index'])->name('dashboard');

    Route::get('/documents', [ResidentDocumentController::class, 'index'])->name('documents.index');
    Route::get('/documents/my-requests', [ResidentDocumentController::class, 'myRequests'])->name('documents.my-requests');
    Route::get('/documents/create/{type}', [ResidentDocumentController::class, 'create'])->name('documents.create');
    Route::get('/documents/create', fn () => redirect()->route('resident.documents.create', ['type' => \App\Support\DocumentTypeRegistry::slug(\App\Support\DocumentTypeRegistry::names()[0])]));
    Route::post('/documents', [ResidentDocumentController::class, 'store'])->name('documents.store');
    Route::get('/documents/{document:request_id}', [ResidentDocumentController::class, 'show'])->name('documents.show');

    Route::get('/job-seekers', [ResidentJobSeekerController::class, 'index'])->name('job-seekers.index');
    Route::get('/job-seekers/create', [ResidentJobSeekerController::class, 'create'])->name('job-seekers.create');
    Route::post('/job-seekers', [ResidentJobSeekerController::class, 'store'])->name('job-seekers.store');
    Route::get('/job-seekers/{jobSeeker:application_id}', [ResidentJobSeekerController::class, 'show'])->name('job-seekers.show');

    Route::get('/summons', [ResidentSummonsController::class, 'index'])->name('summons.index');
    Route::get('/summons/create', [ResidentSummonsController::class, 'create'])->name('summons.create');
    Route::post('/summons', [ResidentSummonsController::class, 'store'])->name('summons.store');
    Route::get('/summons/{summon:report_id}', [ResidentSummonsController::class, 'show'])->name('summons.show');

    Route::get('/transfers', [ResidentTransferController::class, 'index'])->name('transfers.index');
    Route::get('/transfers/create', [ResidentTransferController::class, 'create'])->name('transfers.create');
    Route::post('/transfers', [ResidentTransferController::class, 'store'])->name('transfers.store');

    Route::get('/appointments', [ResidentAppointmentController::class, 'index'])->name('appointments.index');
    Route::post('/appointments', [ResidentAppointmentController::class, 'store'])->name('appointments.store');

    Route::get('/aid-received', [ResidentAidReceivedController::class, 'index'])->name('aid-received.index');

    Route::get('/announcements', [ResidentAnnouncementController::class, 'index'])->name('announcements.index');

    Route::get('/notifications', [ResidentNotificationController::class, 'index'])->name('notifications.index');
    Route::patch('/notifications/{notification:notification_id}/read', [ResidentNotificationController::class, 'markRead'])->name('notifications.mark-read');

    Route::get('/household', [ResidentHouseholdController::class, 'index'])->name('household.index');
    Route::post('/household', [ResidentHouseholdController::class, 'store'])->name('household.store');
    Route::delete('/household/{member:member_id}', [ResidentHouseholdController::class, 'destroy'])->name('household.destroy');

    Route::get('/pwd-requests', [ResidentPwdRequestController::class, 'index'])->name('pwd-requests.index');
    Route::post('/pwd-requests', [ResidentPwdRequestController::class, 'store'])->name('pwd-requests.store');

    Route::get('/messenger', [ResidentMessengerController::class, 'index'])->name('messenger.index');
    Route::post('/messenger', [ResidentMessengerController::class, 'store'])->name('messenger.store');

    Route::get('/job-postings', [ResidentJobPostingController::class, 'index'])->name('job-postings.index');

    Route::get('/profile', [ResidentProfileController::class, 'show'])->name('profile.show');
    Route::patch('/profile', [ResidentProfileController::class, 'update'])->name('profile.update');

    Route::get('/settings', [ResidentSettingsController::class, 'index'])->name('settings.index');
    Route::patch('/settings/password', [ResidentSettingsController::class, 'updatePassword'])->name('settings.update-password');
});

Route::prefix('healthworker')->middleware(['auth', 'healthworker'])->name('healthworker.')->group(function () {
    Route::get('/dashboard', [HealthWorkerDashboardController::class, 'index'])->name('dashboard');

    Route::get('/appointments', [HealthWorkerAppointmentController::class, 'index'])->name('appointments.index');
    Route::patch('/appointments/{appointment:appointment_id}/status', [HealthWorkerAppointmentController::class, 'updateStatus'])->name('appointments.update-status');

    Route::get('/citizens', [HealthWorkerCitizenController::class, 'index'])->name('citizens.index');

    Route::get('/health-profiles', [HealthWorkerHealthProfileController::class, 'index'])->name('health-profiles.index');
    Route::post('/health-profiles', [HealthWorkerHealthProfileController::class, 'store'])->name('health-profiles.store');
    Route::patch('/health-profiles/{healthProfile:health_profile_id}', [HealthWorkerHealthProfileController::class, 'update'])->name('health-profiles.update');

    Route::get('/pregnancy-validations', [HealthWorkerPregnancyValidationController::class, 'index'])->name('pregnancy-validations.index');
    Route::patch('/pregnancy-validations/{pregnancyValidation:validation_id}', [HealthWorkerPregnancyValidationController::class, 'update'])->name('pregnancy-validations.update');

    Route::get('/vulnerable-sectors', [HealthWorkerVulnerableSectorController::class, 'index'])->name('vulnerable-sectors.index');

    Route::get('/aid-distribution', [HealthWorkerAidDistributionController::class, 'index'])->name('aid-distribution.index');
    Route::post('/aid-distribution', [HealthWorkerAidDistributionController::class, 'store'])->name('aid-distribution.store');

    Route::get('/announcements', [HealthWorkerAnnouncementController::class, 'index'])->name('announcements.index');

    Route::get('/notifications', [HealthWorkerNotificationController::class, 'index'])->name('notifications.index');

    Route::get('/reports', [HealthWorkerReportController::class, 'index'])->name('reports.index');

    Route::get('/statistics', [HealthWorkerStatisticsController::class, 'index'])->name('statistics.index');
});
