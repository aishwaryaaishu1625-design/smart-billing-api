<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Plan;

class PlanController extends Controller
{
    public function get_plans() {
        $plans = Plan::select('id','name','price','monthly_limit')->orderBy('price')->get();
        if($plans){
             return response()->json(['status' => 1, 'msg' => 'Plan List','Data' => $plans], 200);
        }else{
            return response()->json(['status' => 0, 'msg' => 'Something Went Wrong!'], 403);
        }
        return response()->json($response);
    }
}
