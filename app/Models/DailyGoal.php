<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DailyGoal extends Model
{
    protected $table = 'daily_goals';

    protected $fillable = ['goal', 'for_date', 'met', 'miss_note'];

    protected $casts = ['for_date' => 'date', 'met' => 'boolean'];
}
