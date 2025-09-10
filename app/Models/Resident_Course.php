<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Resident_Course extends Model
{
    protected $table = 'Resident_Course';
    protected $primaryKey = 'Resident_Course_Id';
    protected $fillable = [
        'Course_Code',
        'nim',
        'Term_Id',
        'Thajaran_Id'
    ];
    public $timestamps = true;
}
