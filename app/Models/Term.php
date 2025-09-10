<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Term extends Model
{
    protected $table = 'Mstr_Term';
    protected $primaryKey = 'Semester_Id';
    public $timestamps = false;
}
