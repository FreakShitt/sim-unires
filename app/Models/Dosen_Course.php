<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dosen_Course extends Model
{
    protected $table = 'Dosen_Course';
    protected $primaryKey = 'Dosen_Course_Id';
    protected $fillable = [
        'Dosen_Id',
        'Course_Offered_Id',
        'created_by'
    ];
    public $timestamps = true;
}
