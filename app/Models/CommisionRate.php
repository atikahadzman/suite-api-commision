<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CommisionRate extends Model
{
    protected $fillable = [
        'level',
        'rate',
        'updated_by'
    ];
}
