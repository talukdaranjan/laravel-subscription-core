<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubscriptionUsage extends Model
{
    protected $fillable = [
        'subscription_id',
        'feature_key',
        'used',
        'valid_until'
    ];

    protected $casts = [
        'valid_until' => 'datetime'
    ];

    /* ---------------- RELATIONS ---------------- */

    public function subscription()
    {
        return $this->belongsTo(Subscription::class);
    }

    /* ---------------- SCOPES ---------------- */

    public function scopeValid($q)
    {
        return $q->where(function ($q) {
            $q->whereNull('valid_until')
                ->orWhere('valid_until', '>', now());
        });
    }

    /* ---------------- HELPERS ---------------- */

    public function expired()
    {
        return $this->valid_until && now()->gte($this->valid_until);
    }
}
