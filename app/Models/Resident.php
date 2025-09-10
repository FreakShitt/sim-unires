<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Resident extends Model
{
    protected $connection = 'mysql_unires';
    protected $table = 'resident';
    public $timestamps = false;
    protected $guarded = ['*'];
}
