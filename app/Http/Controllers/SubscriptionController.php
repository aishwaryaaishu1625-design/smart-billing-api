<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\UsageCounter;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class SubscriptionController extends Controller
{
    public function subscribe(Request $request) {
        $data = $request->all();
        $validator = Validator::make($data,[
            'plan_id' => 'required|exists:plans,id',
        ]);
        if ($validator->fails()) {
            return response()->json(['status' => 0,'errors' => $validator->errors()], 422);
        }
        $userId = auth()->id();
        if (!$userId) {
            return response()->json(['status' => 0,'msg' => 'Unauthorized'], 401);
        }

        $plan = Plan::findOrFail($request->plan_id);
        $start = now();
        $end = now()->addMonth();
         $activeSubscription = Subscription::where('user_id', $userId)->where('status', 'active')->where('end_date', '>=', now()) ->first();
        if ($activeSubscription) {
            if ($activeSubscription->plan_id == $plan->id) {
                return response()->json(['status' => 0,'msg' => 'You have already purchased this plan.'], 409);
            }
            return response()->json(['status' => 0,'msg' => 'You already have an active subscription.'], 409);
        }
        
        $subscription = Subscription::updateOrCreate(['user_id' => $userId],['plan_id' => $plan->id,'start_date' => $start,'end_date' => $end,'status' => 'active']);

        $usage_counter = UsageCounter::updateOrCreate(['user_id' => $userId],['used_units' => 0,'cycle_start' => $start,'cycle_end' => $end]);
        if($subscription){
            return response()->json(['status' => 1, 'msg' => "Subscribed successfully"],201);
        }else{
            return response()->json(['status' => 0, 'msg' => "something went wrong!"],403);
        }
    }

    public function mySubscription()
    {
        return response()->json(['status' => 1,'data' => auth()->user()->subscription()->with('plan')->first()]);
    }


    public function checkAndUpdateSubscriptions()
    {
        $now = Carbon::now();
        $subscriptions = Subscription::with(['plan', 'usageCounter'])->where('status', 'active')->get();
        foreach ($subscriptions as $subscription) {

            /** DATE EXPIRY CHECK */
            if ($subscription->end_date <= $now) {
                $subscription->update(['status' => 'expired']);
                continue;
            }

            /** USAGE LIMIT CHECK */
            if ($subscription->usageCounter && $subscription->plan->unit_limit !== null && $subscription->usageCounter->used_units >= $subscription->plan->unit_limit) {
                $subscription->update(['status' => 'expired']);
                continue;
            }
            /** BILLING CYCLE RESET */
            if ($subscription->usageCounter && $subscription->usageCounter->cycle_end <= $now) {
                $subscription->usageCounter->update([
                    'used_units'  => 0,
                    'cycle_start' => $now,
                    'cycle_end'   => $now->copy()->addMonth()
                ]);
            }
        }
    }
}

