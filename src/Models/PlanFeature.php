<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class PlanFeature extends Model
{
    protected $fillable = [
        'plan_id',
        'key',
        'label',
        'slug',
        'value',
        'reset_period',
        'reset_interval'
    ];

    /* ---------------- BOOT ---------------- */

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($feature) {

            if (empty($feature->slug)) {
                $feature->slug = Str::slug($feature->label);
            }

            if (empty($feature->key)) {
                $feature->key = Str::snake($feature->label);
            }
        });
    }

    /* ---------------- RELATIONS ---------------- */

    public function plan()
    {
        return $this->belongsTo(Plan::class);
    }

    /* ---------------- HELPERS ---------------- */

    public function isUnlimited()
    {
        return (int)$this->value === -1;
    }

    public function isEnabled()
    {
        return (int)$this->value === 1;
    }

    public function limit()
    {
        return (int)$this->value;
    }
}
