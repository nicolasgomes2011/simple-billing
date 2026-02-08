<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bill extends Model
{
    protected $fillable = [
        'description',
        'amount',
        'due_date',
        'category_id',
        'vendor_id',
        'recurrence',
        'status',
    ];
}
