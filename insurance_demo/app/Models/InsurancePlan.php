<?php

namespace App\Models;
use App\Models\User;

use Illuminate\Database\Eloquent\Model;

class InsurancePlan extends Model
{
    //
    protected $fillable = ['user_id', 'company_name', 'plan_name', 'coverage', 'monthly_cost'];
    // User se belongsTo relation, agar ek insurance plan kisi ek user ka hota hai
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
