<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UsageController extends Controller
{
    public function consume() {
        $user = auth()->user();
        $subscription = $user->subscription;
        if (!$subscription || $subscription->status !== 'active') {
            return response()->json(['error' => 'No active subscription'], 403);
        }
        $usage = $user->usageCounter;
        $plan = $subscription->plan;
        if (now()->gt($usage->cycle_end)) {
            $usage->update([
                'used_units' => 0,
                'cycle_start' => now(),
                'cycle_end' => now()->addMonth()
            ]);
        }
        if ($plan->monthly_limit === null) {
            return response()->json(['message' => 'Usage consumed (unlimited)']);
        }
        if ($usage->used_units >= $plan->monthly_limit) {
            return response()->json(['error' => 'Usage limit exceeded'], 429);
        }
        $usage->increment('used_units');
        return response()->json(['message' => 'Usage consumed']);
    }

    public function stats() {
        return auth()->user()->usageCounter;
    }
}
