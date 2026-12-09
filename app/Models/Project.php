<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'user_id',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function consent(): HasOne
    {
        return $this->hasOne(ProjectConsent::class);
    }

    public function rmarReview(): HasOne
    {
        return $this->hasOne(RmarReview::class);
    }

    public function rmarEvaluations(): HasMany
    {
        return $this->hasMany(RmarEvaluation::class);
    }

    public function dataWithdrawals(): HasMany
    {
        return $this->hasMany(DataWithdrawal::class);
    }

    public function consentQuestions(): HasMany
    {
        return $this->hasMany(ConsentQuestion::class);
    }

    public function isConsentReadyForRelease(): bool
    {
        $consent = $this->relationLoaded('consent')
            ? $this->consent
            : $this->consent()->first();

        return $consent !== null && $consent->isReadyForRelease();
    }

    /**
     * Gatekeeper RMAR: memblokir rilis jika ada checkpoint RMAR bernilai 0 atau 1
     * (atau N/A tanpa alasan). Jika RMAR belum diinisialisasi sama sekali pada proyek
     * yang sudah memiliki consent disetujui, status dianggap belum lulus audit RMAR
     * bila $requireInitialized bernilai true.
     */
    public function isRmarReadyForRelease(bool $requireInitialized = false): bool
    {
        if (! Setting::isRmarAuditEnabled()) {
            return true;
        }

        $evaluations = $this->relationLoaded('rmarEvaluations')
            ? $this->rmarEvaluations
            : $this->rmarEvaluations()->get();

        if ($evaluations->isEmpty()) {
            return ! $requireInitialized;
        }

        return $evaluations->every(fn (RmarEvaluation $eval) => ! $eval->isBlocking());
    }

    public function rmarBlockingCheckpoints(): array
    {
        if (! Setting::isRmarAuditEnabled()) {
            return [];
        }

        $evaluations = $this->relationLoaded('rmarEvaluations')
            ? $this->rmarEvaluations
            : $this->rmarEvaluations()->get();

        return $evaluations
            ->filter(fn (RmarEvaluation $eval) => $eval->isBlocking())
            ->pluck('checkpoint_id')
            ->values()
            ->all();
    }

    /**
     * Gatekeeper gabungan (AI-Consent Approved + RMAR tanpa rating 0/1).
     */
    public function isReadyForTicketRelease(): bool
    {
        return $this->isConsentReadyForRelease() && $this->isRmarReadyForRelease(false);
    }

    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }

    public function stakeholders()
    {
        return $this->hasMany(Stakeholder::class);
    }

    public function interviewSessions()
    {
        return $this->hasMany(InterviewSession::class);
    }

    public function summaries(): HasMany
    {
        return $this->hasMany(ProjectSummary::class);
    }
}
