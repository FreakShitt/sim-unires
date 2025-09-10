<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    protected $connection = 'mysql_unires';
    protected $table = 'mahasiswa';
    public $timestamps = false;
    protected $fillable = ['user_moodle_id', 'email'];
}
