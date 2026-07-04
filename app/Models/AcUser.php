<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

class AcUser extends Authenticatable
{
    protected $table = 'ac_users';

    protected $primaryKey = 'user_id';

    protected $fillable = [
        'role_id', 'barangay_id', 'resident_code', 'philsys_id',
        'first_name', 'middle_name', 'last_name', 'suffix',
        'date_of_birth', 'gender', 'email', 'phone_number',
        'is_email_verified', 'is_phone_verified', 'username', 'password',
        'user_type', 'status', 'last_login',
    ];

    protected $hidden = ['password', 'remember_token', 'session_token'];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'date_of_birth' => 'date',
            'is_email_verified' => 'boolean',
            'is_phone_verified' => 'boolean',
            'minor_pii_locked' => 'boolean',
            'minor_approved_at' => 'datetime',
            'last_login' => 'datetime',
        ];
    }

    public function getAuthIdentifierName(): string
    {
        return 'user_id';
    }

    public function getNameAttribute(): string
    {
        return trim("{$this->first_name} {$this->middle_name} {$this->last_name}");
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(AcRole::class, 'role_id', 'role_id');
    }

    public function barangay(): BelongsTo
    {
        return $this->belongsTo(LocBarangay::class, 'barangay_id', 'barangay_id');
    }

    public function barangayAdminAssignments(): HasMany
    {
        return $this->hasMany(AcBarangayAdmin::class, 'user_id', 'user_id');
    }

    public function documentRequests(): HasMany
    {
        return $this->hasMany(DocumentRequest::class, 'user_id', 'user_id');
    }

    public function summonsReports(): HasMany
    {
        return $this->hasMany(SummonsReport::class, 'user_id', 'user_id');
    }

    public function recordTransfers(): HasMany
    {
        return $this->hasMany(RecordTransfer::class, 'user_id', 'user_id');
    }

    public function isBarangayAdmin(): bool
    {
        return $this->role?->slug === 'barangay_admin';
    }

    public function isResident(): bool
    {
        return $this->role?->slug === 'resident';
    }

    public function isAdmin(): bool
    {
        return $this->isBarangayAdmin();
    }

    public function isHealthWorker(): bool
    {
        return $this->role?->slug === 'healthworker';
    }

    public function isStaff(): bool
    {
        return $this->isAdmin() || $this->isHealthWorker();
    }

    public function managedBarangayIds(): array
    {
        if ($this->isBarangayAdmin() || $this->isHealthWorker()) {
            $ids = $this->barangayAdminAssignments()->pluck('barangay_id')->all();

            if ($this->barangay_id) {
                $ids[] = $this->barangay_id;
            }

            return array_values(array_unique($ids));
        }

        return $this->barangay_id ? [$this->barangay_id] : [];
    }

    public function residentProfile(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(ResidentProfile::class, 'user_id', 'user_id');
    }

    public function healthProfile(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(HealthProfile::class, 'user_id', 'user_id');
    }

    public function householdMembers(): HasMany
    {
        return $this->hasMany(HouseholdMember::class, 'head_user_id', 'user_id');
    }

    public function appNotifications(): HasMany
    {
        return $this->hasMany(AppNotification::class, 'user_id', 'user_id');
    }
}
