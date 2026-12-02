<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MoedPlan extends Model
{
    protected $table = 'moed_plans';

    protected $fillable = ['festival_name', 'starts_on', 'candles', 'shul_name', 'meal', 'guests', 'ready', 'plan'];

    protected $casts = ['starts_on' => 'date', 'ready' => 'boolean'];
}
