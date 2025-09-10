<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Myklass_Student_Nilai extends Model
{
    protected $table = 'Myklass_Student_Nilai';
    protected $primaryKey = 'Myklass_Student_Nilai_Id';
    protected $fillable = ['Myklass_Student_Nilai_Id', 'Thajaran_Id', 'Term_Id', 'nim', 'Course_Offered_Id', 'Index_Class_Id', 'Hasil_Ujian_Ke', 'Nilai_Angka', 'Nilai_Huruf'];
    public $timestamps = true;
}
