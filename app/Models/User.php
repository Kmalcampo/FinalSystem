<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'is_active',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class);
    }

    public function clientCases(): HasMany
    {
        return $this->hasMany(LegalCase::class, 'client_id');
    }

    public function lawyerCases(): HasMany
    {
        return $this->hasMany(LegalCase::class, 'lawyer_id');
    }

    public function uploadedDocuments(): HasMany
    {
        return $this->hasMany(Document::class, 'uploaded_by');
    }

    public function authoredCaseNotes(): HasMany
    {
        return $this->hasMany(CaseNote::class, 'author_id');
    }

    public function caseAssignments(): HasMany
    {
        return $this->hasMany(CaseAssignment::class);
    }

    public function hasRole(string $role): bool
    {
        $normalized = Str::slug($role);

        return $this->roles()
            ->where(function ($query) use ($role, $normalized) {
                $query->where('name', $role)->orWhere('slug', $normalized);
            })
            ->exists();
    }

    public function hasAnyRole(array $roles): bool
    {
        foreach ($roles as $role) {
            if ($this->hasRole($role)) {
                return true;
            }
        }

        return false;
    }

    public function hasPermission(string $permission): bool
    {
        if ($this->hasRole('Admin')) {
            return true;
        }

        $normalized = Str::slug($permission, '.');

        return $this->roles()
            ->whereHas('permissions', function ($query) use ($permission, $normalized) {
                $query->where('name', $permission)
                    ->orWhere('slug', $normalized)
                    ->orWhere('slug', $permission);
            })
            ->exists();
    }
}
