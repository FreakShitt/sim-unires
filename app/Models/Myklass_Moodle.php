<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Myklass_Moodle extends Model
{
    protected $connection = 'mysql_unires';
    protected $table = 'myklass_moodle_url';
    public $timestamps = false;
    protected $guarded = ['*'];
}
