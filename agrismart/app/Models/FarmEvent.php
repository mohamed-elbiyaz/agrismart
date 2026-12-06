<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmEvent extends Model
{
    //
    protected $fillable = ['user_id', 'type', 'cost', 'event_date', 'notes'];
}
