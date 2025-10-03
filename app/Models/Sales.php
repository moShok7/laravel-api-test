<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sales extends Model
{
      protected $fillable = ['external_id','amount','currency','sale_date'];
}
