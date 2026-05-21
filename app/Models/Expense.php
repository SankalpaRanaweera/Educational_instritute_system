<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
     protected $fillable = ['water_bill', 'electricity_bill', 'other_bill', 'month'];
}
