<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course_Moodle extends Model
{
    protected $table = 'Mstr_Course_Moodle';
    protected $primaryKey = 'Moodle_Id';
    protected $fillable = ['Course_Code','Term_Id', 'Thajaran_Id', 'Index_Class_Id', 'Course_Moodle_Id', 'Short_Name_Moodle', 'Group_Moodle_Id', 'created_by', 'Jml_Pertemuan'];
    public $timestamps = true;
}
