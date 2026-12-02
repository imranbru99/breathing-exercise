<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BreathRound extends Model
{
    protected $table = 'breath_rounds';

    protected $fillable = ['pattern', 'minutes', 'after', 'note'];

    protected $casts = [];
}
