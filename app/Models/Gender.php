<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gender extends Model
{
    protected $table = 'Mstr_Gender';
    protected $primaryKey = 'Gender_Id';
    public $incrementing = false;
    public $timestamps = false;
}
