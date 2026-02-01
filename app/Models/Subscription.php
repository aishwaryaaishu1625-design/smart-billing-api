<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
     protected $fillable = [ 'user_id', 'plan_id','start_date','end_date', 'status'];
     
     public function plan() {
        return $this->belongsTo(Plan::class);
     }

      public function usageCounter()
      {
          return $this->hasOne(UsageCounter::class, 'user_id', 'user_id');
      }
}
