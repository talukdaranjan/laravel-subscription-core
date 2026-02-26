<?php

namespace App\Services;

use App\Models\PlanFeature;

class SubscriptionFeatureService
{
    public static function feature($org, $key): ?PlanFeature
    {
        return optional($org->subscription)->feature($key);
    }

    public static function limit($org, $key): ?int
    {
        return optional(self::feature($org, $key))->limit();
    }

    public static function unlimited($org, $key): bool
    {
        return optional(self::feature($org, $key))->isUnlimited();
    }

    public static function enabled($org, $key): bool
    {
        return optional(self::feature($org, $key))->isEnabled();
    }

    /* -----------------------------------------
       USAGE
    ----------------------------------------- */

    public static function usage($org, $key): int
    {
        return optional(
            $org->subscription
                ?->usages()
                ->valid()
                ->where('feature_key', $key)
                ->first()
        )->used ?? 0;
    }

    public static function remaining($org, $key): ?int
    {
        if (self::unlimited($org, $key)) return null;

        return self::limit($org, $key) - self::usage($org, $key);
    }

    public static function canUse($org, $key, $increment = 1): bool
    {
        if (! $org->subscription?->isActive()) return false;

        if (self::unlimited($org, $key)) return true;

        return self::remaining($org, $key) >= $increment;
    }

    /* -----------------------------------------
       RECORD USAGE
    ----------------------------------------- */

    public static function record($org, $key, $count = 1): void
    {
        $subscription = $org->subscription;

        $feature = self::feature($org, $key);

        if (! $feature || $feature->isUnlimited()) return;

        $usage = $subscription->usages()
            ->firstOrCreate([
                'feature_key' => $key
            ]);

        // Reset logic
        if ($feature->reset_period) {

            if (! $usage->valid_until || $usage->expired()) {

                $usage->valid_until = self::resetDate($feature);
                $usage->used = 0;
            }
        }

        $usage->increment('used', $count);
    }

    /* -----------------------------------------
       RESET PERIOD
    ----------------------------------------- */

    protected static function resetDate($feature)
    {
        return match ($feature->reset_interval) {
            'day' => now()->addDays($feature->reset_period),
            'month' => now()->addMonths($feature->reset_period),
        };
    }
}
