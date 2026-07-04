<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AcRole extends Model
{
    protected $table = 'ac_roles';

    protected $primaryKey = 'role_id';

    protected $fillable = ['name', 'slug', 'description', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function users(): HasMany
    {
        return $this->hasMany(AcUser::class, 'role_id', 'role_id');
    }

    public function isBarangayAdmin(): bool
    {
        return $this->slug === 'barangay_admin';
    }

    public function isResident(): bool
    {
        return $this->slug === 'resident';
    }
}
