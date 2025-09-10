<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Myklass_Dosen_Enroll extends Model
{
    protected $table = 'Myklass_Dosen_Enroll';
    protected $primaryKey = 'Myklass_Dosen_Enroll_Id';
    protected $fillable = ['Dosen_Id', 'Course_Offered_Id', 'Index_Class_Id' ,'created_by'];
    public $timestamps = true;
}
