<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
    protected $fillable = [
        'organization_id',
        'plan_id',
        'trial_ends_at',
        'starts_at',
        'ends_at',
        'canceled_at',
        'is_active'
    ];

    protected $casts = [
        'trial_ends_at' => 'datetime',
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'canceled_at' => 'datetime'
    ];

    /* ---------------- RELATIONS ---------------- */

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function plan()
    {
        return $this->belongsTo(Plan::class);
    }

    public function usages()
    {
        return $this->hasMany(SubscriptionUsage::class);
    }

    /* ---------------- SCOPES ---------------- */

    public function scopeActive($q)
    {
        return $q->where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('ends_at')
                    ->orWhere('ends_at', '>', now());
            });
    }

    public function scopeTrialing($q)
    {
        return $q->whereNotNull('trial_ends_at')
            ->where('trial_ends_at', '>', now());
    }

    public function scopeExpired($q)
    {
        return $q->whereNotNull('ends_at')
            ->where('ends_at', '<', now());
    }

    /* ---------------- HELPERS ---------------- */

    public function isTrialing()
    {
        return $this->trial_ends_at && now()->lt($this->trial_ends_at);
    }

    public function isCanceled()
    {
        return ! is_null($this->canceled_at);
    }

    public function isExpired()
    {
        return $this->ends_at && now()->gte($this->ends_at);
    }

    public function isActive()
    {
        if ($this->isCanceled()) return false;
        if ($this->isExpired()) return false;
        return true;
    }

    public function feature($key)
    {
        return $this->plan->feature($key);
    }

    public function featureLimit($key)
    {
        return optional($this->feature($key))->limit();
    }

    public function featureUnlimited($key)
    {
        return optional($this->feature($key))->isUnlimited();
    }
}
