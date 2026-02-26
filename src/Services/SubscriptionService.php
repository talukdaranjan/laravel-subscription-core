<?php

namespace App\Services;

use App\Models\Plan;
use App\Models\Subscription;

class SubscriptionService
{
    public static function build($org, Plan $plan, $start = null): Subscription
    {
        $start ??= now();

        return Subscription::create([
            'organization_id' => $org->id,
            'plan_id' => $plan->id,
            'starts_at' => $start,
            'trial_ends_at' => self::trialEnd($plan, $start),
            'ends_at' => self::periodEnd($plan, $start),
        ]);
    }

    protected static function trialEnd(Plan $plan, $start)
    {
        if (!$plan->trial_period) return null;

        return PeriodService::addInterval(
            $start,
            $plan->trial_period,
            $plan->trial_interval
        );
    }

    protected static function periodEnd(Plan $plan, $start)
    {
        return PeriodService::addInterval(
            $start,
            $plan->invoice_period,
            $plan->invoice_interval
        );
    }
}
