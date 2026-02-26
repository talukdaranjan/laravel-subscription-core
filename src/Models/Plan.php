<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'price',
        'currency',
        'invoice_period',
        'invoice_interval',
        'trial_period',
        'trial_interval',
        'grace_period',
        'grace_interval',
        'is_active'
    ];

    /* ---------------- RELATIONS ---------------- */

    public function features()
    {
        return $this->hasMany(PlanFeature::class);
    }

    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }

    /* ---------------- SCOPES ---------------- */

    public function scopeActive($q)
    {
        return $q->where('is_active', true);
    }

    public function scopeSlug($q, $slug)
    {
        return $q->where('slug', $slug);
    }

    /* ---------------- HELPERS ---------------- */

    public function feature($key)
    {
        return $this->features->firstWhere('key', $key);
    }

    public function featureValue($key)
    {
        return optional($this->feature($key))->value;
    }
}
