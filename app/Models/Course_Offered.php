<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course_Offered extends Model
{
    protected $table = 'Mstr_Course_Offered';
    protected $primaryKey = 'Course_Offered_Id';
    protected $fillable = ['Course_Id','Term_Id', 'Thajaran_Id', 'Index_Class_Id', 'Course_Moodle_Id', 'Short_Name_Moodle', 'Group_Moodle_Id', 'created_by', 'Jml_Pertemuan', 'Angkatan_Id'];
    public $timestamps = true;
}
