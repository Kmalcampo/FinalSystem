<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;

class LegalCase extends Model
{
    use HasFactory;

    protected $table = 'cases';

    protected $fillable = [
        'client_id',
        'lawyer_id',
        'case_number',
        'title',
        'case_type',
        'status',
        'opened_at',
        'closed_at',
    ];

    protected $casts = [
        'opened_at' => 'datetime',
        'closed_at' => 'datetime',
    ];

    public function client(): BelongsTo
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    public function lawyer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'lawyer_id');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(Document::class, 'case_id');
    }

    public function hearings(): HasMany
    {
        return $this->hasMany(Hearing::class, 'case_id');
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class, 'case_id');
    }

    public function notes(): HasMany
    {
        return $this->hasMany(CaseNote::class, 'case_id');
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(CaseAssignment::class, 'case_id');
    }

    public function scopeVisibleTo(Builder $query, User $user): Builder
    {
        if ($user->hasRole('Admin')) {
            return $query;
        }

        if ($user->hasRole('Client')) {
            return $query->where('client_id', $user->id);
        }

        if ($user->hasAnyRole(['Lawyer', 'Paralegal'])) {
            return $query->where(function (Builder $subQuery) use ($user) {
                $subQuery->where('lawyer_id', $user->id)
                    ->orWhereHas('assignments', function (Builder $assignmentQuery) use ($user) {
                        $assignmentQuery->where('user_id', $user->id);
                    });
            });
        }

        if ($user->hasAnyRole(['Judge', 'Court Clerk'])) {
            return $query;
        }

        return $query->whereRaw('1 = 0');
    }
}
