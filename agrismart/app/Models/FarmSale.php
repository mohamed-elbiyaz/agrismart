<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmSale extends Model
{
    //
    protected $fillable = ['user_id', 'product', 'amount', 'sale_date'];
}
