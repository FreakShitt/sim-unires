<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Myklass_Student_Enroll extends Model
{
    protected $table = 'Myklass_Student_Enroll';
    protected $primaryKey = 'Myklass_Student_Enroll_Id';
    protected $fillable = ['Term_Id', 'Thajaran_Id', 'nim', 'Course_Offered_Id', 'Index_Class_Id', 'created_by'];
    public $timestamps = true;
}
