<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SyncJob extends Model
{
    protected $fillable = [
        'job_id',
        'type',
        'status',
        'data',
        'result',
        'error'
    ];

    protected $casts = [
        'data' => 'array',
        'result' => 'array'
    ];
}
