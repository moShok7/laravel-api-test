<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Incomes extends Model
{
       protected $fillable = ['external_id','amount','currency','income_date'];
}
