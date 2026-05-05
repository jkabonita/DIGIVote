<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class Election extends Model
{
    public const STATUS_DRAFT = 'draft';
    public const STATUS_SCHEDULED = 'scheduled';
    public const STATUS_LIVE = 'live';
    public const STATUS_CLOSED = 'closed';

    protected $fillable = [
        'title',
        'description',
        'start_date',
        'end_date',
        'is_active',
        'status',
        'published_at',
        'closed_at',
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'is_active' => 'boolean',
        'published_at' => 'datetime',
        'closed_at' => 'datetime',
    ];

    public function getLifecycleStatusAttribute(): string
    {
        $status = (string)($this->status ?? self::STATUS_DRAFT);

        if ($status === self::STATUS_DRAFT || $status === self::STATUS_CLOSED) {
            return $status;
        }

        $now = now();
        $start = $this->start_date instanceof Carbon ? $this->start_date : ($this->start_date ? Carbon::parse($this->start_date) : null);
        $end = $this->end_date instanceof Carbon ? $this->end_date : ($this->end_date ? Carbon::parse($this->end_date) : null);

        if ($end && $now->greaterThan($end)) {
            return self::STATUS_CLOSED;
        }

        if ($start && $now->lessThan($start)) {
            return self::STATUS_SCHEDULED;
        }

        return $this->is_active ? self::STATUS_LIVE : self::STATUS_SCHEDULED;
    }

    public function publish(): void
    {
        $this->status = self::STATUS_SCHEDULED;
        $this->published_at = $this->published_at ?? now();

        // If the election window already started, publishing activates it immediately.
        if ($this->start_date && now()->greaterThanOrEqualTo($this->start_date) && (!$this->end_date || now()->lessThanOrEqualTo($this->end_date))) {
            $this->status = self::STATUS_LIVE;
            $this->is_active = true;
        } else {
            $this->is_active = false;
        }

        $this->closed_at = null;
        $this->save();
    }

    public function openNow(): void
    {
        $this->status = self::STATUS_LIVE;
        $this->published_at = $this->published_at ?? now();
        $this->closed_at = null;
        $this->is_active = true;
        $this->save();
    }

    public function closeNow(): void
    {
        $this->status = self::STATUS_CLOSED;
        $this->closed_at = now();
        $this->is_active = false;
        $this->save();
    }

    public function unlockToDraft(): void
    {
        $this->status = self::STATUS_DRAFT;
        $this->is_active = false;
        $this->published_at = null;
        $this->closed_at = null;
        $this->save();
    }

    public function isEditable(): bool
    {
        return $this->lifecycle_status === self::STATUS_DRAFT;
    }

    public function positions()
    {
        return $this->hasMany(Position::class);
    }

    public function auditLogs()
    {
        return $this->hasMany(AuditLog::class);
    }
}
