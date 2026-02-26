<?php

namespace App\Services;

use App\Models\Subscription;
use App\Models\Plan;
use App\Services\PeriodService;

class SubscriptionLifecycleService
{
    /* -----------------------------------------
       CREATE
    ----------------------------------------- */

    public static function create($org, Plan $plan): Subscription
    {
        return SubscriptionService::build($org, $plan);
    }

    /* -----------------------------------------
       UPGRADE / CHANGE PLAN
    ----------------------------------------- */

    public static function changePlan(Subscription $subscription, Plan $newPlan): Subscription
    {
        $start = now();

        $subscription->update([
            'plan_id' => $newPlan->id,
            'starts_at' => $start,
            'trial_ends_at' => self::trialEnd($newPlan, $start),
            'ends_at' => self::periodEnd($newPlan, $start),
            'canceled_at' => null,
            'is_active' => true
        ]);

        // Reset usage on change
        $subscription->usages()->delete();

        return $subscription;
    }

    /* -----------------------------------------
       RENEW
    ----------------------------------------- */

    public static function renew(Subscription $subscription): Subscription
    {
        $plan = $subscription->plan;
        $start = now();

        $subscription->update([
            'starts_at' => $start,
            'ends_at' => self::periodEnd($plan, $start),
            'canceled_at' => null,
            'is_active' => true
        ]);

        // Reset usage
        $subscription->usages()->delete();

        return $subscription;
    }

    /* -----------------------------------------
       CANCEL
    ----------------------------------------- */

    public static function cancel(Subscription $subscription, $immediate = false): Subscription
    {
        $subscription->update([
            'canceled_at' => now(),
            'ends_at' => $immediate ? now() : $subscription->ends_at,
            'is_active' => $immediate ? false : true
        ]);

        return $subscription;
    }

    /* -----------------------------------------
       TRIAL LOGIC
    ----------------------------------------- */

    protected static function trialEnd(Plan $plan, $start)
    {
        if (!$plan->trial_period) return null;

        return PeriodService::addInterval(
            $start,
            $plan->trial_period,
            $plan->trial_interval
        );
    }

    /* -----------------------------------------
       PERIOD LOGIC
    ----------------------------------------- */

    protected static function periodEnd(Plan $plan, $start)
    {
        return PeriodService::addInterval(
            $start,
            $plan->invoice_period,
            $plan->invoice_interval
        );
    }
}
