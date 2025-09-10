<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Myklass_Sched extends Model
{
    protected $table = 'Myklass_Sched';
    protected $primaryKey = 'Myklass_Sched_Id';
    protected $fillable = ['Course_Offered_Id', 'Description', 'Description_Id', 'Thajaran_Id', 'Term_Id', 'Index_Class_Id', 'Tanggal','created_by'];
    public $timestamps = true;
}
