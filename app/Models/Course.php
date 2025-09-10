<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $table = 'Mstr_Course';
    protected $primaryKey = 'Course_Id';
    protected $fillable = ['Course_Code', 'Name_Of_Course', 'Name_Of_English', 'Term_Id', 'Thajaran_Id'];
    public $timestamps = true;
}
